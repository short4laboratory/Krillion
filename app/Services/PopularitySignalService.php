<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * The free Wikimedia popularity signals for an answer:
 *
 * - its English Wikipedia article and Wikidata item
 * - Wikidata sitelinks: how many Wikipedias and sister projects have an entry for it
 * - the median of its last 12 months of page views, which ignores a single viral month
 *
 * Wikimedia rate-limits anonymous clients, so a 429 or 503 pauses every request until its Retry-After passes.
 */
class PopularitySignalService
{
    public const string WIKIPEDIA_API = 'https://en.wikipedia.org/w/api.php';

    public const string WIKIDATA_API = 'https://www.wikidata.org/w/api.php';

    public const string PAGEVIEWS_API = 'https://wikimedia.org/api/rest_v1/metrics/pageviews/per-article/en.wikipedia/all-access/user';

    /**
     * The most titles or Wikidata ids the Action APIs accept in one request.
     */
    public const int TITLES_PER_REQUEST = 50;

    public const int MEDIAN_MONTHS = 12;

    /**
     * Cache key holding the time until which Wikimedia has asked us to stop sending requests.
     */
    public const string BACKOFF_CACHE_KEY = 'wikipedia:backoff-until';

    private const int DEFAULT_BACKOFF_SECONDS = 60;

    /**
     * The article and Wikidata item for up to 50 titles, following redirects ("Czechia" → "Czech Republic").
     *
     * Returns null when Wikipedia can't be reached or is rate limiting; otherwise an entry per requested
     * title that is null when the article doesn't exist or is a disambiguation page.
     *
     * @param  list<string>  $titles
     * @return array<string, array{title: string, qid: ?string}|null>|null
     */
    public function articles(array $titles): ?array
    {
        $titles = array_values(array_unique($titles));
        $this->guardBatchSize($titles);

        if ($titles === [] || $this->backoffUntil() !== null) {
            return $titles === [] ? [] : null;
        }

        $renamed = [];
        $pages = [];
        $continue = [];

        do {
            $response = $this->get(self::WIKIPEDIA_API, [
                'action' => 'query',
                'prop' => 'pageprops',
                'ppprop' => 'disambiguation|wikibase_item',
                'titles' => implode('|', $titles),
                'redirects' => 1,
                'format' => 'json',
                'formatversion' => 2,
                ...$continue,
            ]);

            if ($response === null || ! $this->succeeded($response)) {
                return null;
            }

            foreach ([...$response->json('query.normalized', []), ...$response->json('query.redirects', [])] as $rename) {
                $renamed[$rename['from']] = $rename['to'];
            }

            foreach ($response->json('query.pages', []) as $page) {
                $pages[$page['title']] = array_replace($pages[$page['title']] ?? [], $page);
            }

            $continue = $response->json('continue', []);
        } while ($continue !== []);

        return collect($titles)->mapWithKeys(function (string $title) use ($renamed, $pages): array {
            $resolved = $title;

            for ($hops = 0; isset($renamed[$resolved]) && $hops < 3; $hops++) {
                $resolved = $renamed[$resolved];
            }

            $page = $pages[$resolved] ?? null;
            $isUsable = $page !== null
                && ! ($page['missing'] ?? false)
                && ! ($page['invalid'] ?? false)
                && ! array_key_exists('disambiguation', $page['pageprops'] ?? []);

            return [$title => $isUsable ? [
                'title' => $page['title'],
                'qid' => $page['pageprops']['wikibase_item'] ?? null,
            ] : null];
        })->all();
    }

    /**
     * How many Wikimedia sites (language Wikipedias and sister projects) link each of up to 50 Wikidata items.
     * Returns null when Wikidata can't be reached; items Wikidata doesn't have are left out.
     *
     * @param  list<string>  $qids
     * @return array<string, int>|null
     */
    public function sitelinks(array $qids): ?array
    {
        $qids = array_values(array_unique($qids));
        $this->guardBatchSize($qids);

        if ($qids === [] || $this->backoffUntil() !== null) {
            return $qids === [] ? [] : null;
        }

        $response = $this->get(self::WIKIDATA_API, [
            'action' => 'wbgetentities',
            'ids' => implode('|', $qids),
            'props' => 'sitelinks',
            'format' => 'json',
        ]);

        if ($response === null || ! $this->succeeded($response)) {
            return null;
        }

        return collect($response->json('entities', []))
            ->reject(fn (array $entity): bool => array_key_exists('missing', $entity))
            ->mapWithKeys(fn (array $entity, string $qid): array => [$qid => count($entity['sitelinks'] ?? [])])
            ->all();
    }

    /**
     * The median of an article's page views over the last 12 complete months, counting months with no
     * views (or before the article existed) as 0. Returns null when Wikimedia can't be reached.
     */
    public function medianMonthlyViews(string $title, ?CarbonInterface $today = null): ?int
    {
        if ($this->backoffUntil() !== null) {
            return null;
        }

        $lastMonth = ($today ?? now())->copy()->startOfMonth()->subMonth();
        $firstMonth = $lastMonth->copy()->subMonths(self::MEDIAN_MONTHS - 1);
        $article = rawurlencode(str_replace(' ', '_', $title));

        $response = $this->get(
            self::PAGEVIEWS_API."/{$article}/monthly/{$firstMonth->format('Ymd')}00/{$lastMonth->endOfMonth()->format('Ymd')}00",
            [],
        );

        if ($response === null) {
            return null;
        }

        if ($response->notFound()) {
            return 0;
        }

        if (! $this->succeeded($response)) {
            return null;
        }

        $views = array_map(fn (array $item): int => (int) $item['views'], $response->json('items', []));
        $views = array_pad(array_slice($views, -self::MEDIAN_MONTHS), self::MEDIAN_MONTHS, 0);
        sort($views);
        $middle = intdiv(self::MEDIAN_MONTHS, 2);

        return (int) round(($views[$middle - 1] + $views[$middle]) / 2);
    }

    /**
     * When Wikimedia has asked us to pause, the time we may resume.
     */
    public function backoffUntil(): ?Carbon
    {
        $until = Cache::get(self::BACKOFF_CACHE_KEY);

        return $until !== null && now()->lt($until) ? Carbon::parse($until) : null;
    }

    /**
     * @param  list<string>  $items
     */
    private function guardBatchSize(array $items): void
    {
        if (count($items) > self::TITLES_PER_REQUEST) {
            throw new \InvalidArgumentException('Request at most '.self::TITLES_PER_REQUEST.' at a time.');
        }
    }

    /**
     * @param  array<string, mixed>  $query
     */
    private function get(string $url, array $query): ?Response
    {
        try {
            return $this->client()->get($url, $query);
        } catch (ConnectionException $exception) {
            Log::warning('Popularity source unreachable.', ['url' => $url, 'error' => $exception->getMessage()]);

            return null;
        }
    }

    private function client(): PendingRequest
    {
        return Http::withUserAgent(config('services.wikipedia.user_agent'))
            ->timeout(config('services.wikipedia.timeout'))
            ->acceptJson();
    }

    private function succeeded(Response $response): bool
    {
        if (in_array($response->status(), [429, 503], true)) {
            $seconds = (int) ($response->header('Retry-After') ?: self::DEFAULT_BACKOFF_SECONDS);
            Cache::put(self::BACKOFF_CACHE_KEY, now()->addSeconds($seconds)->toIso8601String(), $seconds);
            Log::notice('Wikimedia requests paused by rate limiting.', ['seconds' => $seconds]);

            return false;
        }

        return $response->successful();
    }
}
