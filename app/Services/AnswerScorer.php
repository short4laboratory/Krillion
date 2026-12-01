<?php

namespace App\Services;

use App\Enums\FishClass;
use App\Models\AcceptedAnswer;
use App\Models\DiveAnswer;
use App\Models\Question;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Scores a correct answer by how rarely people would think of it.
 *
 * Each answer's prior share of guesses (from SalienceModel) is blended with what real divers have said,
 * Bayesian-style: the prior counts as PRIOR_STRENGTH imaginary divers spread across the whole question,
 * so the crowd gradually takes over. An answer is then compared with the average of the question's top
 * three answers, on a log scale whose ceiling grows with the size of the answer key, and blended with
 * its rank among the answers.
 *
 * Only divers who answered before the current one are counted, so the first to find an answer gets
 * its full rarity.
 */
class AnswerScorer
{
    public const int MAX_POINTS = 100;

    /**
     * Even the most obvious correct answer is worth this much.
     */
    public const int MIN_CORRECT_POINTS = 10;

    /**
     * Scores are rounded to this step, matching the fish-class bands.
     */
    public const int POINT_STEP = 10;

    /**
     * How many imaginary divers the prior is worth, spread across all of a question's answers.
     */
    public const float PRIOR_STRENGTH = 60.0;

    /**
     * On large keys the prior is worth this many imaginary divers per answer instead, so one repeat
     * can't vault an obscure answer past most of the key.
     */
    public const float PRIOR_STRENGTH_PER_ANSWER = 3.0;

    /**
     * Real answers start at WARMUP_COUNT_DAMPING strength and ramp linearly to full strength by this
     * many answers, so a few testers repeating the same rare answer don't collapse its rarity.
     */
    public const int CROWD_WARMUP_THRESHOLD = 30;

    public const float WARMUP_COUNT_DAMPING = 0.5;

    /**
     * Rarity is measured against the average share of this many top answers, not a single outlier.
     */
    public const int TOP_ANCHOR_COUNT = 3;

    /**
     * Full rarity takes an answer DYNAMIC_RATIO_PER_ANSWER × (answers on the key) times rarer than
     * the top answers, kept between the floor and ceiling, so 100 is reachable on short keys too.
     */
    public const float MAX_RARITY_RATIO_CEILING = 100.0;

    public const float MIN_RARITY_RATIO_FLOOR = 12.0;

    public const float DYNAMIC_RATIO_PER_ANSWER = 1.2;

    /**
     * How much of an answer's rarity comes from how much rarer it is, and how much from its rank.
     */
    public const float RATIO_BLEND_WEIGHT = 0.75;

    public const float PERCENTILE_BLEND_WEIGHT = 0.25;

    /**
     * Below 1 this bends the curve upward, so moderately rare answers score generously
     * while full points still need a truly obscure one.
     */
    public const float GENEROSITY_CURVE = 0.65;

    private const float MIN_SHARE = 1e-7;

    public function score(Question $question, AcceptedAnswer $accepted): ScoredAnswer
    {
        $previousCounts = $this->previousCounts($question);
        $points = $this->pointsByKey($this->priorSharesByKey($question), $previousCounts)[$accepted->key] ?? self::MAX_POINTS;

        return new ScoredAnswer(
            $accepted->key,
            $points,
            FishClass::fromPoints($points),
            $accepted->pageviews,
            $accepted->median_monthly_views,
            $previousCounts[$accepted->key] ?? 0,
        );
    }

    /**
     * Points for every answer on a key, given each answer's prior share and how many divers gave it before.
     *
     * @param  array<string, float>  $priorShareByKey
     * @param  array<string, int>  $previousCountsByKey
     * @return array<string, int>
     */
    public function pointsByKey(array $priorShareByKey, array $previousCountsByKey = []): array
    {
        $shares = $this->effectiveSharesByKey($priorShareByKey, $previousCountsByKey);

        if ($shares === []) {
            return [];
        }

        arsort($shares);
        $answerCount = count($shares);
        $anchorCount = min(self::TOP_ANCHOR_COUNT, $answerCount);
        $topAnchor = array_sum(array_slice($shares, 0, $anchorCount)) / $anchorCount;
        $maxRatio = min(self::MAX_RARITY_RATIO_CEILING, max(self::MIN_RARITY_RATIO_FLOOR, self::DYNAMIC_RATIO_PER_ANSWER * $answerCount));
        $ranks = $this->tiedRanks($shares);
        $topShare = reset($shares);
        $hasSpread = ($topShare - end($shares)) > 1e-12;

        $points = [];

        foreach ($shares as $key => $share) {
            $isFavourite = $hasSpread && abs($share - $topShare) <= 1e-12;
            $ratio = max(1.0, $topAnchor / max($share, self::MIN_SHARE));
            $ratioRarity = min(1.0, log($ratio) / log($maxRatio));
            $percentileRarity = $answerCount > 1 ? $ranks[$key] / ($answerCount - 1) : 0.0;
            $rarity = $isFavourite ? 0.0 : self::RATIO_BLEND_WEIGHT * $ratioRarity + self::PERCENTILE_BLEND_WEIGHT * $percentileRarity;

            $points[$key] = $this->pointsForRarity($rarity);
        }

        return $points;
    }

    /**
     * Each answer's share of guesses: the prior (worth PRIOR_STRENGTH divers) plus earlier divers' answers.
     *
     * @param  array<string, float>  $priorShareByKey
     * @param  array<string, int>  $previousCountsByKey
     * @return array<string, float>
     */
    public function effectiveSharesByKey(array $priorShareByKey, array $previousCountsByKey = []): array
    {
        $counts = array_intersect_key($previousCountsByKey, $priorShareByKey);
        $total = array_sum($counts);
        $priorStrength = max(self::PRIOR_STRENGTH, self::PRIOR_STRENGTH_PER_ANSWER * count($priorShareByKey));
        $damping = self::WARMUP_COUNT_DAMPING
            + (1.0 - self::WARMUP_COUNT_DAMPING) * min(1.0, $total / self::CROWD_WARMUP_THRESHOLD);

        return array_map(
            fn (string $key): float => ($priorStrength * $priorShareByKey[$key] + $damping * ($counts[$key] ?? 0))
                / ($priorStrength + $damping * $total),
            array_combine(array_keys($priorShareByKey), array_keys($priorShareByKey)),
        );
    }

    /**
     * The most popular answers for each question, by prior share plus crowd answers.
     *
     * @param  Collection<int, Question>  $questions
     * @return array<int, list<string>>
     */
    public function mostCommonAnswers(Collection $questions, int $limit = 3): array
    {
        $questions = EloquentCollection::make($questions->all())->loadMissing('acceptedAnswers');

        $countsByQuestion = DiveAnswer::query()
            ->toBase()
            ->whereIn('question_id', $questions->modelKeys())
            ->whereNotNull('answer_key')
            ->select('question_id', 'answer_key')
            ->selectRaw('count(*) as times_given')
            ->groupBy('question_id', 'answer_key')
            ->get()
            ->groupBy('question_id');

        return $questions->toBase()->mapWithKeys(function (Question $question) use ($limit, $countsByQuestion): array {
            $counts = collect($countsByQuestion->get($question->id, []))
                ->mapWithKeys(fn (object $row): array => [$row->answer_key => (int) $row->times_given])
                ->all();
            $shares = $this->effectiveSharesByKey($this->priorSharesByKey($question), $counts);
            $labels = $question->acceptedAnswers->pluck('label', 'key');
            arsort($shares);

            return [
                $question->id => collect(array_slice(array_keys($shares), 0, $limit))
                    ->map(fn (string $key): string => $labels[$key])
                    ->all(),
            ];
        })->all();
    }

    /**
     * Each answer's prior share, summing to 1. Questions not yet measured with the current signals fall back
     * to the previous popularity weights, then to an even split; unmeasured answers join the rare tail.
     *
     * @return array<string, float>
     */
    public function priorSharesByKey(Question $question): array
    {
        $acceptedAnswers = $question->loadMissing('acceptedAnswers')->acceptedAnswers;
        $column = $acceptedAnswers->contains(fn (AcceptedAnswer $accepted): bool => $accepted->prior_share !== null) ? 'prior_share' : 'weight';
        $values = $acceptedAnswers->mapWithKeys(fn (AcceptedAnswer $accepted): array => [$accepted->key => $accepted->{$column}]);
        $known = $values->filter(fn (?float $value): bool => $value !== null && $value > 0);

        if ($column !== 'prior_share' && $acceptedAnswers->isNotEmpty()) {
            Log::warning('Question has no prior shares yet; run krillion:fetch-popularity.', ['question' => $question->slug]);
        }

        if ($known->isEmpty()) {
            return $values->map(fn (): float => 1 / $values->count())->all();
        }

        $tail = (float) $known->min();
        $filled = $values->map(fn (?float $value): float => $value !== null && $value > 0 ? $value : $tail);
        $total = $filled->sum();

        return $filled->map(fn (float $value): float => $value / $total)->all();
    }

    /**
     * 0 (the favourite) to 1 (rarest), curved generously, scaled to 10–100 in steps of 10.
     */
    private function pointsForRarity(float $rarity): int
    {
        $points = self::MIN_CORRECT_POINTS + (self::MAX_POINTS - self::MIN_CORRECT_POINTS) * max(0.0, min(1.0, $rarity)) ** self::GENEROSITY_CURVE;
        $rounded = (int) (round($points / self::POINT_STEP) * self::POINT_STEP);

        return max(self::MIN_CORRECT_POINTS, min(self::MAX_POINTS, $rounded));
    }

    /**
     * Zero-based rank of each share (largest first, already sorted), with ties sharing their average rank.
     *
     * @param  array<string, float>  $sortedShares
     * @return array<string, float>
     */
    private function tiedRanks(array $sortedShares): array
    {
        $keys = array_keys($sortedShares);
        $ranks = [];

        for ($start = 0; $start < count($keys); $start = $end) {
            $end = $start + 1;

            while ($end < count($keys) && abs($sortedShares[$keys[$end]] - $sortedShares[$keys[$start]]) <= 1e-12) {
                $end++;
            }

            for ($index = $start; $index < $end; $index++) {
                $ranks[$keys[$index]] = ($start + $end - 1) / 2.0;
            }
        }

        return $ranks;
    }

    /**
     * How many divers gave each answer before now. The current answer isn't saved until after it is
     * scored, so it never counts against itself.
     *
     * @return array<string, int>
     */
    private function previousCounts(Question $question): array
    {
        return $question->diveAnswers()
            ->toBase()
            ->whereNotNull('answer_key')
            ->select('answer_key')
            ->selectRaw('count(*) as times_given')
            ->groupBy('answer_key')
            ->pluck('times_given', 'answer_key')
            ->map(fn (mixed $count): int => (int) $count)
            ->all();
    }
}
