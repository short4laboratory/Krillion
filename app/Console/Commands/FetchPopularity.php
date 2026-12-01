<?php

namespace App\Console\Commands;

use App\Models\AcceptedAnswer;
use App\Models\Question;
use App\Services\AnswerMatcher;
use App\Services\AnswerScorer;
use App\Services\PopularitySignalService;
use App\Services\QrankIndex;
use App\Services\SalienceModel;
use App\Services\SubtlexFrequencyService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Sleep;

/**
 * Measures every answer on the active answer keys with free popularity signals, then turns them into
 * each question's prior shares (see SalienceModel):
 *
 * 1. Its Wikipedia article and Wikidata item (50 titles per request), trying its explicit article,
 *    "{label} {question suffix}" such as "Cancer (constellation)", then the bare label, and skipping
 *    titles that are missing or disambiguation pages.
 * 2. Wikidata sitelinks, 50 items per request.
 * 3. QRank, from the local dump downloaded by `krillion:sync-datasets`.
 * 4. SUBTLEX-US spoken word frequency of the answer's name, from the local word list.
 * 5. The median of 12 months of page views, one request per article (also shown to players).
 *
 * Resumable: answers already measured are skipped unless --fresh is given, and the prior shares of the
 * chosen questions are always recomputed from the stored signals.
 */
#[Signature('krillion:fetch-popularity
    {--fresh : Re-measure answers that already have popularity}
    {--question= : Only this question (id or slug)}
    {--recompute-only : Recompute prior shares from stored signals without any requests}
    {--inspect : Print each answer\'s signals, prior share and cold-start points}')]
#[Description('Measure the popularity of every accepted answer and compute each question\'s prior shares')]
class FetchPopularity extends Command
{
    /**
     * Give up on a request after this many rate-limit pauses in a row.
     */
    private const int MAX_ATTEMPTS = 5;

    public function handle(
        PopularitySignalService $signals,
        QrankIndex $qrank,
        SubtlexFrequencyService $subtlex,
        SalienceModel $salience,
        AnswerScorer $scorer,
    ): int {
        $questions = Question::query()
            ->active()
            ->when($this->option('question'), fn ($query, string $question) => $query->where(
                fn ($query) => $query->where('slug', $question)->orWhere('id', $question)
            ))
            ->orderBy('id')
            ->get();

        if ($questions->isEmpty()) {
            $this->components->error('No matching active questions.');

            return self::FAILURE;
        }

        if (! $this->option('recompute-only') && ! $this->measure($questions, $signals, $qrank, $subtlex)) {
            $this->components->error('Wikimedia could not be reached. Run the command again to resume.');

            return self::FAILURE;
        }

        $this->recompute($questions, $salience, $scorer);

        return self::SUCCESS;
    }

    /**
     * @param  Collection<int, Question>  $questions
     */
    private function measure(Collection $questions, PopularitySignalService $signals, QrankIndex $qrank, SubtlexFrequencyService $subtlex): bool
    {
        $answers = AcceptedAnswer::query()
            ->with('question')
            ->whereIn('question_id', $questions->modelKeys())
            ->when(! $this->option('fresh'), fn ($query) => $query->whereNull('popularity_fetched_at'))
            ->orderBy('id')
            ->get();

        if ($answers->isEmpty()) {
            $this->components->info('Every accepted answer already has a popularity measurement.');

            return true;
        }

        if ($this->option('fresh')) {
            AcceptedAnswer::query()->whereKey($answers->modelKeys())->update(['popularity_fetched_at' => null, 'median_monthly_views' => null]);
            $answers->each->forceFill(['median_monthly_views' => null]);
        }

        foreach (['QRank' => $qrank->isAvailable(), 'SUBTLEX-US' => $subtlex->isAvailable()] as $dataset => $isAvailable) {
            if (! $isAvailable) {
                $this->components->warn("{$dataset} isn't downloaded, so it's left out. Run krillion:sync-datasets to add it.");
            }
        }

        $this->components->info("Measuring {$answers->count()} answers.");

        return $this->resolveArticles($signals, $answers)
            && $this->fetchSitelinks($signals, $answers)
            && $this->lookUpLocalDatasets($qrank, $subtlex, $answers)
            && $this->fetchMedianMonthlyViews($signals, $answers);
    }

    /**
     * Find each answer's article, trying its candidate titles in order.
     *
     * @param  Collection<int, AcceptedAnswer>  $answers
     */
    private function resolveArticles(PopularitySignalService $signals, Collection $answers): bool
    {
        $candidates = $answers->mapWithKeys(fn (AcceptedAnswer $answer): array => [
            $answer->id => collect([
                $answer->article,
                $answer->question->article_suffix ? "{$answer->label} {$answer->question->article_suffix}" : null,
                $answer->label,
            ])->filter()->unique()->values()->all(),
        ]);

        $resolved = [];
        $knownTitles = [];

        for ($round = 0; $round < 3; $round++) {
            $pending = $candidates->filter(fn (array $titles, int $id): bool => ! isset($resolved[$id]) && isset($titles[$round]));
            $titles = $pending->map(fn (array $titles): string => $titles[$round])
                ->reject(fn (string $title): bool => array_key_exists($title, $knownTitles))
                ->unique()
                ->values();

            foreach ($titles->chunk(PopularitySignalService::TITLES_PER_REQUEST) as $chunk) {
                $results = $this->withRetry($signals, fn () => $signals->articles($chunk->values()->all()));

                if ($results === null) {
                    return false;
                }

                $knownTitles = [...$knownTitles, ...$results];
                $this->pace('requests_per_minute');
            }

            foreach ($pending as $id => $titles) {
                if (($knownTitles[$titles[$round]] ?? null) !== null) {
                    $resolved[$id] = $knownTitles[$titles[$round]];
                }
            }
        }

        $matcher = app(AnswerMatcher::class);

        foreach ($answers as $answer) {
            $article = $resolved[$answer->id] ?? null;

            if ($article === null) {
                $this->components->warn("{$answer->question->slug}: no Wikipedia article found for {$answer->label}; it joins the rare tail.");
            }

            $answer->update([
                'resolved_article' => $article['title'] ?? null,
                'wikidata_qid' => $article['qid'] ?? null,
                'is_disambiguated' => $article !== null && $matcher->normalize($article['title']) !== $matcher->normalize($answer->label),
                ...($article === null ? ['sitelinks_count' => null, 'qrank_score' => null, 'median_monthly_views' => null] : []),
            ]);
        }

        return true;
    }

    /**
     * @param  Collection<int, AcceptedAnswer>  $answers
     */
    private function fetchSitelinks(PopularitySignalService $signals, Collection $answers): bool
    {
        $sitelinks = [];

        foreach ($answers->pluck('wikidata_qid')->filter()->unique()->chunk(PopularitySignalService::TITLES_PER_REQUEST) as $chunk) {
            $results = $this->withRetry($signals, fn () => $signals->sitelinks($chunk->values()->all()));

            if ($results === null) {
                return false;
            }

            $sitelinks = [...$sitelinks, ...$results];
            $this->pace('requests_per_minute');
        }

        foreach ($answers->whereNotNull('wikidata_qid') as $answer) {
            $answer->update(['sitelinks_count' => $sitelinks[$answer->wikidata_qid] ?? null]);
        }

        return true;
    }

    /**
     * @param  Collection<int, AcceptedAnswer>  $answers
     */
    private function lookUpLocalDatasets(QrankIndex $qrank, SubtlexFrequencyService $subtlex, Collection $answers): bool
    {
        $qids = $answers->pluck('wikidata_qid')->filter()->unique()->values()->all();

        if ($qrank->isAvailable() && $qids !== []) {
            $missing = array_values(array_diff($qids, array_keys($qrank->scores($qids))));
            $this->components->task('Looking up QRank for '.count($qids).' Wikidata items', fn () => $qrank->index($missing) >= 0);
        }

        $scores = $qrank->scores($qids);

        foreach ($answers as $answer) {
            $answer->update([
                'qrank_score' => $answer->wikidata_qid === null ? null : ($scores[$answer->wikidata_qid] ?? null),
                'subtlex_zipf' => $subtlex->zipf($answer->label),
                ...($answer->resolved_article === null ? ['popularity_fetched_at' => now()] : []),
            ]);
        }

        return true;
    }

    /**
     * One request per article, reusing medians already measured for the same article on another question.
     *
     * @param  Collection<int, AcceptedAnswer>  $answers
     */
    private function fetchMedianMonthlyViews(PopularitySignalService $signals, Collection $answers): bool
    {
        $pending = $answers->whereNotNull('resolved_article')->groupBy('resolved_article');
        $known = AcceptedAnswer::query()
            ->whereIn('resolved_article', $pending->keys())
            ->whereNotNull('median_monthly_views')
            ->pluck('median_monthly_views', 'resolved_article');

        $progress = $this->output->createProgressBar($pending->count());
        $progress->start();

        foreach ($pending as $title => $answersForTitle) {
            $median = $known[$title] ?? null;

            if ($median === null) {
                $median = $this->withRetry($signals, fn () => $signals->medianMonthlyViews($title));

                if ($median === null) {
                    $progress->clear();

                    return false;
                }

                $this->pace('pageviews_requests_per_minute');
            }

            AcceptedAnswer::query()->whereKey($answersForTitle->modelKeys())->update([
                'median_monthly_views' => $median,
                'popularity_fetched_at' => now(),
            ]);
            $progress->advance();
        }

        $progress->finish();
        $this->newLine(2);

        return true;
    }

    /**
     * Recompute each question's salience and prior shares from its stored signals.
     *
     * @param  Collection<int, Question>  $questions
     */
    private function recompute(Collection $questions, SalienceModel $salience, AnswerScorer $scorer): void
    {
        $sources = [];

        foreach ($questions as $question) {
            $answers = $question->acceptedAnswers()->get()->keyBy('key');
            $priors = $salience->priors($answers->map(fn (AcceptedAnswer $answer): array => [
                'qrank' => $answer->qrank_score,
                'sitelinks' => $answer->sitelinks_count,
                'monthly_views' => $answer->median_monthly_views,
                'zipf' => $answer->subtlex_zipf,
                'is_disambiguated' => $answer->is_disambiguated,
            ])->all());

            DB::transaction(function () use ($answers, $priors): void {
                foreach ($priors as $key => $prior) {
                    $answers[$key]->update([
                        'salience_score' => $prior['salience'],
                        'prior_share' => $prior['prior_share'],
                        'popularity_source' => $prior['source'],
                    ]);
                }
            });

            foreach ($priors as $prior) {
                $sources[$prior['source']] = ($sources[$prior['source']] ?? 0) + 1;
            }

            if ($this->option('inspect')) {
                $this->inspect($question, $answers, $priors, $scorer);
            }
        }

        arsort($sources);
        $this->components->info('Prior shares computed for '.$questions->count().' questions.');

        foreach ($sources as $source => $count) {
            $this->components->twoColumnDetail($source, (string) $count);
        }
    }

    /**
     * @param  \Illuminate\Support\Collection<string, AcceptedAnswer>  $answers
     * @param  array<string, array{salience: float, prior_share: float, source: string}>  $priors
     */
    private function inspect(Question $question, \Illuminate\Support\Collection $answers, array $priors, AnswerScorer $scorer): void
    {
        $points = $scorer->pointsByKey(array_map(fn (array $prior): float => $prior['prior_share'], $priors));
        uasort($priors, fn (array $a, array $b): int => $b['prior_share'] <=> $a['prior_share']);

        $this->newLine();
        $this->line("<options=bold>{$question->slug}</> · {$question->prompt}");
        $this->table(
            ['Answer', 'QRank', 'Sitelinks', 'Views/mo', 'Zipf', 'Source', 'Salience', 'Prior', 'Points'],
            collect($priors)->map(fn (array $prior, string $key): array => [
                $answers[$key]->label,
                $answers[$key]->qrank_score === null ? '—' : number_format($answers[$key]->qrank_score),
                $answers[$key]->sitelinks_count ?? '—',
                $answers[$key]->median_monthly_views === null ? '—' : number_format($answers[$key]->median_monthly_views),
                $answers[$key]->subtlex_zipf === null ? '—' : number_format($answers[$key]->subtlex_zipf, 2).($answers[$key]->is_disambiguated ? '*' : ''),
                $prior['source'],
                number_format($prior['salience'], 2),
                number_format($prior['prior_share'] * 100, 2).'%',
                $points[$key],
            ])->values()->all(),
        );
    }

    /**
     * Run a request, waiting out rate limits, until it succeeds or MAX_ATTEMPTS pass.
     *
     * @template TResult
     *
     * @param  callable(): (TResult|null)  $request
     * @return TResult|null
     */
    private function withRetry(PopularitySignalService $signals, callable $request): mixed
    {
        for ($attempt = 1; $attempt <= self::MAX_ATTEMPTS; $attempt++) {
            if ($until = $signals->backoffUntil()) {
                $this->components->warn("Rate limited; waiting until {$until->toTimeString()}.");
                Sleep::until($until);
            }

            $result = $request();

            if ($result !== null) {
                return $result;
            }
        }

        return null;
    }

    private function pace(string $setting): void
    {
        Sleep::for(60 / max(1, (int) config("services.wikipedia.{$setting}")))->seconds();
    }
}
