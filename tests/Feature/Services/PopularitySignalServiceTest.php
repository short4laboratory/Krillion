<?php

use App\Services\PopularitySignalService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;

it('resolves articles and their Wikidata items, following redirects', function () {
    fakeWikipedia(['France' => 567_435, 'Czechia' => ['redirect' => 'Czech Republic'], 'Czech Republic' => 373_285]);

    $results = app(PopularitySignalService::class)->articles(['France', 'Czechia']);

    expect($results)->toBe([
        'France' => ['title' => 'France', 'qid' => fakeQid('France')],
        'Czechia' => ['title' => 'Czech Republic', 'qid' => fakeQid('Czech Republic')],
    ]);
    Http::assertSent(fn (Request $request): bool => str_contains(urldecode($request->url()), 'titles=France|Czechia')
        && str_contains(urldecode($request->url()), 'ppprop=disambiguation|wikibase_item')
        && ! str_contains($request->url(), 'pvipdays'));
});

it('treats missing articles and disambiguation pages as unusable', function () {
    fakeWikipedia(['Mercury' => 'disambiguation']);

    expect(app(PopularitySignalService::class)->articles(['Mercury', 'Nosuchpage']))
        ->toBe(['Mercury' => null, 'Nosuchpage' => null]);
});

it('counts the Wikimedia sites that link each Wikidata item', function () {
    fakeWikipedia(sitelinks: ['Gold' => 277, 'Domestic turkey' => 45]);

    expect(app(PopularitySignalService::class)->sitelinks([fakeQid('Gold'), fakeQid('Domestic turkey'), 'Q0']))
        ->toBe([fakeQid('Gold') => 277, fakeQid('Domestic turkey') => 45]);
});

it('takes the median of the last twelve complete months of page views', function () {
    fakeWikipedia(monthlyViews: ['Durian' => [100, 120, 90, 110, 95, 105, 98, 102, 9_000_000, 101, 99, 97]]);

    $median = app(PopularitySignalService::class)->medianMonthlyViews('Durian', Carbon::parse('2026-11-29'));

    // The viral 9 million month is ignored: the middle two months are 100 and 101.
    expect($median)->toBe(101);
    Http::assertSent(fn (Request $request): bool => str_ends_with($request->url(), '/user/Durian/monthly/2025110100/2026103100'));
});

it('counts months before an article existed as no views', function () {
    fakeWikipedia(monthlyViews: ['New article' => [500, 600, 700]]);

    expect(app(PopularitySignalService::class)->medianMonthlyViews('New article'))->toBe(0);
    Http::assertSent(fn (Request $request): bool => str_contains($request->url(), '/user/New_article/monthly/'));
});

it('treats an article with no page-view data as never viewed', function () {
    fakeWikipedia();

    expect(app(PopularitySignalService::class)->medianMonthlyViews('Nosuchpage'))->toBe(0);
});

it('pauses for as long as Wikimedia asks when rate limited', function () {
    Http::fake(['*' => Http::response('Too many requests', 429, ['Retry-After' => '47'])]);
    $signals = app(PopularitySignalService::class);

    expect($signals->articles(['France']))->toBeNull()
        ->and($signals->sitelinks(['Q142']))->toBeNull()
        ->and($signals->medianMonthlyViews('France'))->toBeNull()
        ->and($signals->backoffUntil()?->diffInSeconds(now(), true))->toEqualWithDelta(47, 2);
    Http::assertSentCount(1);
});

it('refuses more titles than one request allows', function () {
    app(PopularitySignalService::class)->articles(array_map(fn (int $n): string => "Title {$n}", range(1, 51)));
})->throws(InvalidArgumentException::class);
