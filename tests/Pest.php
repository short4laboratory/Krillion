<?php

use App\Models\AcceptedAnswer;
use App\Models\Dive;
use App\Models\Question;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(LazilyRefreshDatabase::class)
    ->beforeEach(fn () => Http::preventStrayRequests())
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/**
 * Create a full dive's worth of questions, all sharing one answer key. Cold-start points follow from the prior shares:
 *
 * - Vanilla: 70% of guesses, the favourite (10 points)
 * - Bosnia and Herzegovina (alias "bosnia"): 15% (50 points)
 * - Pistachio: 12% (60 points)
 * - Liechtenstein: 3%, the rarest (100 points)
 *
 * @return Collection<int, Question>
 */
function createQuestionBank(int $count = Dive::QUESTIONS_PER_DIVE): Collection
{
    return Question::factory()->count($count)->create()->each(function (Question $question): void {
        AcceptedAnswer::factory()->for($question)->labelled('Vanilla')->withPageviews(250_000)->withPriorShare(0.70)->create();
        AcceptedAnswer::factory()->for($question)->labelled('Bosnia and Herzegovina', ['bosnia'])->withPageviews(25_000)->withPriorShare(0.15)->create(['median_monthly_views' => 12_500]);
        AcceptedAnswer::factory()->for($question)->labelled('Pistachio')->withPageviews(20_000)->withPriorShare(0.12)->create();
        AcceptedAnswer::factory()->for($question)->labelled('Liechtenstein')->withPageviews(2_500)->withPriorShare(0.03)->create();
    });
}

/**
 * Create an in-progress dive over the given questions.
 *
 * @param  Illuminate\Support\Collection<int, Question>  $questions
 */
function createDiveFor(Illuminate\Support\Collection $questions): Dive
{
    return Dive::factory()->create(['question_ids' => $questions->pluck('id')->all()]);
}

/**
 * The Wikidata id the fake Wikipedia gives an article.
 */
function fakeQid(string $title): string
{
    return 'Q'.sprintf('%u', crc32($title));
}

/**
 * Fake the Wikipedia Action API, Wikidata and the REST page-view API.
 *
 * - `$articles` maps a title to its 60-day views (from the old measure; any number means it exists), or to 'missing', 'disambiguation', or ['redirect' => 'Other title'].
 *   Titles not listed are missing. Each article's Wikidata item is fakeQid($title).
 * - `$sitelinks` maps a title to how many Wikimedia sites link its item.
 * - `$monthlyViews` maps a title to its views in each of the last 12 months; articles not listed get a 404.
 *
 * @param  array<string, int|string|array{redirect: string}>  $articles
 * @param  array<string, int>  $sitelinks
 * @param  array<string, list<int>>  $monthlyViews
 */
function fakeWikipedia(array $articles = [], array $sitelinks = [], array $monthlyViews = []): void
{
    $query = function (Request $request): array {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $parameters);

        return $parameters;
    };

    Http::fake([
        'en.wikipedia.org/*' => function (Request $request) use ($articles, $query) {
            $redirects = [];
            $pages = [];

            foreach (explode('|', $query($request)['titles'] ?? '') as $title) {
                $entry = $articles[$title] ?? 'missing';

                if (is_array($entry)) {
                    $redirects[] = ['from' => $title, 'to' => $entry['redirect']];
                    $title = $entry['redirect'];
                    $entry = $articles[$title] ?? 'missing';
                }

                $pages[] = match ($entry) {
                    'missing' => ['title' => $title, 'missing' => true],
                    'disambiguation' => ['title' => $title, 'pageprops' => ['disambiguation' => '', 'wikibase_item' => fakeQid($title)], 'pageviews' => ['2026-11-01' => 10]],
                    default => ['title' => $title, 'pageprops' => ['wikibase_item' => fakeQid($title)], 'pageviews' => ['2026-11-01' => $entry - 1, '2026-11-02' => 1, '2026-11-03' => null]],
                };
            }

            return Http::response(['query' => ['redirects' => $redirects, 'pages' => $pages]]);
        },
        'www.wikidata.org/*' => function (Request $request) use ($sitelinks, $query) {
            $byQid = collect($sitelinks)->mapWithKeys(fn (int $count, string $title): array => [fakeQid($title) => $count]);

            return Http::response(['entities' => collect(explode('|', $query($request)['ids'] ?? ''))->mapWithKeys(fn (string $qid): array => [
                $qid => isset($byQid[$qid])
                    ? ['id' => $qid, 'sitelinks' => array_fill_keys(array_map(fn (int $n): string => "site{$n}", range(1, $byQid[$qid])), [])]
                    : ['id' => $qid, 'missing' => ''],
            ])->all()]);
        },
        'wikimedia.org/api/rest_v1/*' => function (Request $request) use ($monthlyViews) {
            preg_match('#/user/([^/]+)/monthly/#', $request->url(), $matches);
            $title = str_replace('_', ' ', rawurldecode($matches[1]));

            return isset($monthlyViews[$title])
                ? Http::response(['items' => array_map(fn (int $views): array => ['views' => $views], $monthlyViews[$title])])
                : Http::response(['type' => 'not_found'], 404);
        },
    ]);
}
