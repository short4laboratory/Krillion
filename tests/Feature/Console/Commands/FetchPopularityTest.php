<?php

use App\Models\AcceptedAnswer;
use App\Models\Question;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Sleep;

beforeEach(function () {
    Sleep::fake();
    $this->directory = storage_path('framework/testing/datasets-'.uniqid());
    File::ensureDirectoryExists($this->directory);
    config([
        'services.qrank.path' => "{$this->directory}/qrank.csv.gz",
        'services.subtlex.path' => "{$this->directory}/subtlex_us.tsv",
    ]);
    $this->question = Question::factory()->create(['slug' => 'constellation', 'article_suffix' => '(constellation)']);
});

afterEach(fn () => File::deleteDirectory($this->directory));

it('measures unmeasured answers, trying the explicit article, then the suffixed label, then the bare label', function () {
    $orion = AcceptedAnswer::factory()->for($this->question)->labelled('Orion')->unmeasured()->create();
    $cancer = AcceptedAnswer::factory()->for($this->question)->labelled('Cancer')->unmeasured()->create();
    $lyra = AcceptedAnswer::factory()->for($this->question)->labelled('Lyra')->unmeasured()->create(['article' => 'Lyra (stars)']);
    fakeWikipedia(
        ['Orion (constellation)' => 40_000, 'Cancer (constellation)' => 11_162, 'Lyra' => 8_000, 'Cancer' => 900_000],
        sitelinks: ['Orion (constellation)' => 150, 'Cancer (constellation)' => 120, 'Lyra' => 90],
        monthlyViews: ['Orion (constellation)' => array_fill(0, 12, 20_000), 'Lyra' => array_fill(0, 12, 4_000)],
    );

    $this->artisan('krillion:fetch-popularity')->assertSuccessful();

    expect($orion->fresh())
        ->resolved_article->toBe('Orion (constellation)')
        ->wikidata_qid->toBe(fakeQid('Orion (constellation)'))
        ->sitelinks_count->toBe(150)
        ->median_monthly_views->toBe(20_000)
        ->popularity_source->toBe('wikimedia_partial')
        ->popularity_fetched_at->not->toBeNull()
        ->and($cancer->fresh())
        ->resolved_article->toBe('Cancer (constellation)')
        ->median_monthly_views->toBe(0)
        ->and($lyra->fresh()->resolved_article)->toBe('Lyra')
        ->and($this->question->acceptedAnswers()->sum('prior_share'))->toEqualWithDelta(1.0, 1e-6)
        ->and($orion->fresh()->prior_share)->toBeGreaterThan($lyra->fresh()->prior_share);
});

it('adds QRank and SUBTLEX-US from the local datasets', function () {
    File::put(config('services.qrank.path'), gzencode("Entity,QRank\n".fakeQid('Cinnamon').",880000\n"));
    File::put(config('services.subtlex.path'), "Word\tFREQcount\ncinnamon\t500\nquark\t300\n");
    $cinnamon = AcceptedAnswer::factory()->for($this->question)->labelled('Cinnamon')->unmeasured()->create();
    $quark = AcceptedAnswer::factory()->for($this->question)->labelled('Quark')->unmeasured()->create(['article' => 'Quark (dairy product)']);
    fakeWikipedia(['Cinnamon (constellation)' => 'missing', 'Cinnamon' => 30_000, 'Quark (dairy product)' => 40_000]);

    $this->artisan('krillion:fetch-popularity')->assertSuccessful();

    expect($cinnamon->fresh())
        ->qrank_score->toBe(880_000)
        ->subtlex_zipf->toBeGreaterThan(3.0)
        ->is_disambiguated->toBeFalse()
        ->and($quark->fresh())
        ->qrank_score->toBeNull()
        ->subtlex_zipf->toBeGreaterThan(3.0)
        ->is_disambiguated->toBeTrue();
});

it('puts an answer with no usable article in the rare tail', function () {
    AcceptedAnswer::factory()->for($this->question)->labelled('Orion')->unmeasured()->create();
    $draco = AcceptedAnswer::factory()->for($this->question)->labelled('Draco')->unmeasured()->create();
    fakeWikipedia(['Orion (constellation)' => 40_000, 'Draco' => 'disambiguation'], sitelinks: ['Orion (constellation)' => 150]);

    $this->artisan('krillion:fetch-popularity')
        ->expectsOutputToContain('no Wikipedia article found for Draco')
        ->assertSuccessful();

    expect($draco->fresh())
        ->resolved_article->toBeNull()
        ->popularity_source->toBe('fallback_tail')
        ->popularity_fetched_at->not->toBeNull();
});

it('reads each article\'s monthly views once, even when several answers share it', function () {
    $otherQuestion = Question::factory()->create();
    AcceptedAnswer::factory()->for($this->question)->labelled('Phoenix')->unmeasured()->create(['article' => 'Phoenix (mythology)']);
    AcceptedAnswer::factory()->for($otherQuestion)->labelled('Phoenix')->unmeasured()->create(['article' => 'Phoenix (mythology)']);
    fakeWikipedia(['Phoenix (mythology)' => 9_000], monthlyViews: ['Phoenix (mythology)' => array_fill(0, 12, 3_000)]);

    $this->artisan('krillion:fetch-popularity')->assertSuccessful();

    expect(AcceptedAnswer::where('median_monthly_views', 3_000)->count())->toBe(2);
    Http::assertSentCount(3);
});

it('skips retired questions', function () {
    $retired = Question::factory()->retired()->create();
    AcceptedAnswer::factory()->for($retired)->labelled('Banana')->unmeasured()->create();

    $this->artisan('krillion:fetch-popularity')
        ->expectsOutputToContain('already has a popularity measurement')
        ->assertSuccessful();
});

it('re-measures everything with --fresh', function () {
    $leo = AcceptedAnswer::factory()->for($this->question)->labelled('Leo')->withPageviews(9_000)->create(['median_monthly_views' => 100]);
    fakeWikipedia(['Leo' => 1, 'Leo (constellation)' => 12_000], monthlyViews: ['Leo (constellation)' => array_fill(0, 12, 700)]);

    $this->artisan('krillion:fetch-popularity', ['--fresh' => true])->assertSuccessful();

    expect($leo->fresh())
        ->resolved_article->toBe('Leo (constellation)')
        ->median_monthly_views->toBe(700);
});

it('measures a single question with --question', function () {
    $other = Question::factory()->create(['slug' => 'planet']);
    $orion = AcceptedAnswer::factory()->for($this->question)->labelled('Orion')->unmeasured()->create();
    $mars = AcceptedAnswer::factory()->for($other)->labelled('Mars')->unmeasured()->create();
    fakeWikipedia(['Orion (constellation)' => 40_000, 'Mars' => 90_000]);

    $this->artisan('krillion:fetch-popularity', ['--question' => 'constellation'])->assertSuccessful();

    expect($orion->fresh()->popularity_fetched_at)->not->toBeNull()
        ->and($mars->fresh()->popularity_fetched_at)->toBeNull();
    Http::assertNotSent(fn (Request $request): bool => str_contains(urldecode($request->url()), 'Mars'));
});

it('recomputes prior shares from stored signals without any requests', function () {
    $common = AcceptedAnswer::factory()->for($this->question)->labelled('Orion')->create(['sitelinks_count' => 150, 'qrank_score' => 9_000_000]);
    $rare = AcceptedAnswer::factory()->for($this->question)->labelled('Pyxis')->create(['sitelinks_count' => 40, 'qrank_score' => 20_000]);
    Http::fake();

    $this->artisan('krillion:fetch-popularity', ['--recompute-only' => true, '--inspect' => true])
        ->expectsOutputToContain('Pyxis')
        ->assertSuccessful();

    expect($common->fresh()->prior_share + $rare->fresh()->prior_share)->toEqualWithDelta(1.0, 1e-6)
        ->and($common->fresh()->prior_share)->toBeGreaterThan($rare->fresh()->prior_share)
        ->and($rare->fresh()->popularity_source)->toBe('wikimedia_partial');
    Http::assertNothingSent();
});

it('fails for a question that does not exist', function () {
    $this->artisan('krillion:fetch-popularity', ['--question' => 'nope'])
        ->expectsOutputToContain('No matching active questions')
        ->assertFailed();
});

it('gives up with an error when Wikipedia keeps rate limiting', function () {
    AcceptedAnswer::factory()->for($this->question)->labelled('Orion')->unmeasured()->create();
    Http::fake(['*' => Http::response('Too many requests', 429, ['Retry-After' => '30'])]);

    $this->artisan('krillion:fetch-popularity')
        ->expectsOutputToContain('could not be reached')
        ->assertFailed();

    Sleep::assertSlept(fn ($duration): bool => $duration->totalSeconds >= 29, times: 4);
});
