<?php

use App\Services\AnswerScorer;
use App\Services\SalienceModel;

/**
 * A realistic answer key of $count answers, from very well known (index 0) to obscure, with every
 * signal falling off together the way it does on real keys.
 *
 * @return array<string, array{qrank: ?int, sitelinks: ?int, monthly_views: ?int, zipf: ?float, is_disambiguated: bool}>
 */
function answerKeySignals(int $count): array
{
    $signals = [];

    for ($index = 0; $index < $count; $index++) {
        $signals["answer{$index}"] = [
            'qrank' => (int) (10 ** (8 - 3.5 * $index / $count)),
            'sitelinks' => (int) round(250 - 240 * $index / $count),
            'monthly_views' => (int) (10 ** (5.5 - 3 * $index / $count)),
            'zipf' => 5.5 - 3.5 * $index / $count,
            'is_disambiguated' => false,
        ];
    }

    return $signals;
}

/**
 * @param  array<string, array{qrank: ?int, sitelinks: ?int, monthly_views: ?int, zipf: ?float, is_disambiguated: bool}>  $signals
 * @return array<string, int>
 */
function coldStartPoints(array $signals): array
{
    $priors = (new SalienceModel)->priors($signals);

    return (new AnswerScorer)->pointsByKey(array_map(fn (array $prior): float => $prior['prior_share'], $priors));
}

const UNKNOWN_ANSWER = ['qrank' => null, 'sitelinks' => null, 'monthly_views' => null, 'zipf' => null, 'is_disambiguated' => false];

it('gives every answer a prior share, summing to one', function () {
    $priors = (new SalienceModel)->priors(answerKeySignals(40));

    expect(array_sum(array_column($priors, 'prior_share')))->toEqualWithDelta(1.0, 1e-6)
        ->and($priors['answer0']['prior_share'])->toBeGreaterThan($priors['answer20']['prior_share'])
        ->and($priors['answer20']['prior_share'])->toBeGreaterThan($priors['answer39']['prior_share'])
        ->and(array_unique(array_column($priors, 'source')))->toBe(['wikimedia_full']);
});

it('spreads a forty-answer key from 10 for the obvious answer to 90+ for the obscure tail', function () {
    $points = coldStartPoints(answerKeySignals(40));

    expect($points['answer0'])->toBe(10)
        ->and($points['answer20'])->toBeGreaterThanOrEqual(40)->toBeLessThanOrEqual(70)
        ->and([$points['answer37'], $points['answer38'], $points['answer39']])->each->toBeGreaterThanOrEqual(90);
});

it('puts an answer with no Wikipedia article in the rare tail rather than the middle', function () {
    $points = coldStartPoints([
        ...answerKeySignals(40),
        'unknown' => UNKNOWN_ANSWER,
        'spokenonly' => [...UNKNOWN_ANSWER, 'zipf' => 3.0],
    ]);

    expect($points['unknown'])->toBeGreaterThanOrEqual(80)
        ->and($points['spokenonly'])->toBeGreaterThanOrEqual(80);
});

it('labels where each prior came from', function () {
    $signals = answerKeySignals(10);
    $signals['answer1']['monthly_views'] = null;

    $priors = (new SalienceModel)->priors([...$signals, 'unknown' => UNKNOWN_ANSWER, 'spokenonly' => [...UNKNOWN_ANSWER, 'zipf' => 3.0]]);

    expect($priors['answer0']['source'])->toBe('wikimedia_full')
        ->and($priors['answer1']['source'])->toBe('wikimedia_partial')
        ->and($priors['unknown']['source'])->toBe('fallback_tail')
        ->and($priors['spokenonly']['source'])->toBe('subtlex_only');
});

it('keeps a common word with a disambiguated article above the obscure answers', function () {
    $signals = answerKeySignals(36);
    // Like "Turkey" (Domestic turkey): a mid-table article, but an everyday spoken word.
    $signals['turkey'] = [...$signals['answer18'], 'zipf' => 5.0, 'is_disambiguated' => true];
    unset($signals['answer18']);

    $priors = (new SalienceModel)->priors($signals);
    $points = coldStartPoints($signals);

    expect($priors['turkey']['salience'])->toBeGreaterThan($priors['answer19']['salience'])
        ->and($priors['turkey']['salience'])->toBeGreaterThan($priors['answer35']['salience'])
        ->and($points['turkey'])->toBeLessThan($points['answer35']);
});

it('counts word frequency less for a disambiguated article than for one named after the answer', function () {
    $signals = answerKeySignals(20);
    $exact = (new SalienceModel)->priors([...$signals, 'quark' => [...$signals['answer10'], 'zipf' => 5.4]]);
    $disambiguated = (new SalienceModel)->priors([...$signals, 'quark' => [...$signals['answer10'], 'zipf' => 5.4, 'is_disambiguated' => true]]);

    expect($disambiguated['quark']['salience'])->toBeLessThan($exact['quark']['salience']);
});

it('stops one viral answer from making ordinary answers look rare', function () {
    $signals = answerKeySignals(40);
    $before = coldStartPoints($signals);
    $signals['answer1']['monthly_views'] *= 10;
    $signals['answer1']['qrank'] *= 10;

    $after = coldStartPoints($signals);

    foreach (['answer10', 'answer20', 'answer25'] as $key) {
        expect(abs($after[$key] - $before[$key]))->toBeLessThanOrEqual(10)
            ->and($after[$key])->toBeLessThan(90);
    }
});

it('splits the guesses evenly when nothing is known about any answer', function () {
    $priors = (new SalienceModel)->priors(['a' => UNKNOWN_ANSWER, 'b' => UNKNOWN_ANSWER]);

    expect($priors['a']['prior_share'])->toBe(0.5)
        ->and($priors['b']['prior_share'])->toBe(0.5);
});

it('interpolates percentiles between neighbouring values', function () {
    expect(SalienceModel::percentile([0.0, 10.0, 20.0], 0.25))->toBe(5.0)
        ->and(SalienceModel::percentile([4.0], 0.1))->toBe(4.0);
});
