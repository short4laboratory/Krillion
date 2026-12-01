<?php

use App\Models\AcceptedAnswer;
use App\Models\DiveAnswer;
use App\Models\Question;
use App\Services\AnswerScorer;

/**
 * Prior shares for $count answers, each a little less popular than the last, summing to 1.
 *
 * @return array<string, float>
 */
function decliningShares(int $count): array
{
    $weights = array_map(fn (int $index): float => 0.8 ** $index, range(0, $count - 1));
    $total = array_sum($weights);

    return array_combine(
        array_map(fn (int $index): string => "answer{$index}", range(0, $count - 1)),
        array_map(fn (float $weight): float => $weight / $total, $weights),
    );
}

it('scores the favourite 10 and rarer answers more, in steps of ten up to 100', function () {
    $points = app(AnswerScorer::class)->pointsByKey(decliningShares(30));

    expect($points['answer0'])->toBe(10)
        ->and($points['answer29'])->toBe(100)
        ->and(collect($points)->every(fn (int $score): bool => $score % 10 === 0))->toBeTrue()
        ->and(array_values($points))->toBe(collect($points)->sort()->values()->all());
});

it('makes 100 points reachable on a short answer key', function () {
    $points = app(AnswerScorer::class)->pointsByKey(decliningShares(15));

    expect($points['answer14'])->toBe(100)
        ->and($points['answer0'])->toBe(10);
});

it('anchors rarity to the top three answers, not one outlier', function () {
    $shares = ['viral' => 0.60, 'second' => 0.12, 'third' => 0.10, 'fourth' => 0.08, 'fifth' => 0.06, 'sixth' => 0.04];

    $points = app(AnswerScorer::class)->pointsByKey($shares);

    // Against the viral answer alone the runner-up is 5x rarer (70 points); against the top three, 2.3x.
    expect($points['viral'])->toBe(10)
        ->and($points['second'])->toBe(50);
});

it('blends the prior with earlier divers, ramping up from half strength while the question warms up', function () {
    $scorer = app(AnswerScorer::class);
    $prior = ['vanilla' => 0.9, 'mango' => 0.1];
    $tenAnswersDamped = 10 * (0.5 + 0.5 * 10 / 30);

    expect($scorer->effectiveSharesByKey($prior))->toBe($prior)
        ->and($scorer->effectiveSharesByKey($prior, ['mango' => 10])['mango'])
        ->toEqualWithDelta((60 * 0.1 + $tenAnswersDamped) / (60 + $tenAnswersDamped), 1e-9)
        ->and($scorer->effectiveSharesByKey($prior, ['mango' => 40])['mango'])
        ->toEqualWithDelta((60 * 0.1 + 40) / (60 + 40), 1e-9);
});

it('ramps the warmup smoothly, with no cliff at 30 answers', function () {
    $scorer = app(AnswerScorer::class);
    $prior = ['vanilla' => 0.9, 'mango' => 0.1];
    $mangoShareAt = fn (int $total): float => $scorer->effectiveSharesByKey($prior, ['mango' => 2, 'vanilla' => $total - 2])['mango'];

    expect($mangoShareAt(30))->toBeLessThan($mangoShareAt(29))
        ->and($mangoShareAt(29) - $mangoShareAt(30))->toBeLessThan(0.002);
});

it('scales the prior with key size, so one repeat barely dents an obscure answer on a large key', function () {
    $weights = array_map(fn (int $index): float => 0.98 ** $index, range(0, 148));
    $shares = array_combine(
        array_map(fn (int $index): string => "answer{$index}", range(0, 148)),
        array_map(fn (float $weight): float => 0.9995 * $weight / array_sum($weights), $weights),
    ) + ['obscure' => 0.0005];
    $scorer = app(AnswerScorer::class);

    expect($scorer->pointsByKey($shares)['obscure'])->toBeGreaterThanOrEqual(90)
        ->and($scorer->pointsByKey($shares, ['obscure' => 1, 'answer0' => 29])['obscure'])->toBeGreaterThanOrEqual(80);
});

it('scores every answer tied for favourite at 10', function () {
    $points = app(AnswerScorer::class)->pointsByKey(['first' => 0.45, 'second' => 0.45, 'third' => 0.07, 'fourth' => 0.03]);

    expect($points['first'])->toBe(10)
        ->and($points['second'])->toBe(10);
});

it('lets the crowd take over: a prior-rare answer everyone gives becomes common', function () {
    $scorer = app(AnswerScorer::class);
    $shares = decliningShares(40);

    $points = $scorer->pointsByKey($shares, ['answer35' => 300]);

    expect($scorer->pointsByKey($shares)['answer35'])->toBeGreaterThanOrEqual(90)
        ->and($points['answer35'])->toBeLessThanOrEqual(30)
        ->and($points['answer39'])->toBeGreaterThanOrEqual(90);
});

it('scores a question from its stored prior shares and earlier divers', function () {
    $question = Question::factory()->create();
    $vanilla = AcceptedAnswer::factory()->for($question)->labelled('Vanilla')->withPriorShare(0.6)->create();
    AcceptedAnswer::factory()->for($question)->labelled('Chocolate')->withPriorShare(0.3)->create();
    $durian = AcceptedAnswer::factory()->for($question)->labelled('Durian')->withPriorShare(0.1)->create();
    DiveAnswer::factory()->count(2)->for($question)->answering('Durian')->create();

    $scored = app(AnswerScorer::class)->score($question, $durian);

    expect(app(AnswerScorer::class)->score($question, $vanilla)->points)->toBe(10)
        ->and($scored->priorDivers)->toBe(2)
        ->and($scored->points)->toBe(app(AnswerScorer::class)->pointsByKey(['vanilla' => 0.6, 'chocolate' => 0.3, 'durian' => 0.1], ['durian' => 2])['durian']);
});

it('falls back to the previous popularity weights for a question without prior shares', function () {
    $question = Question::factory()->create();
    AcceptedAnswer::factory()->for($question)->labelled('Vanilla')->withPageviews(90_000)->create();
    AcceptedAnswer::factory()->for($question)->labelled('Mango')->withPageviews(10_000)->create();

    expect(app(AnswerScorer::class)->priorSharesByKey($question))->toEqual(['vanilla' => 0.9, 'mango' => 0.1]);
});

it('treats an answer added after measuring as part of the rare tail', function () {
    $question = Question::factory()->create();
    AcceptedAnswer::factory()->for($question)->labelled('Vanilla')->withPriorShare(0.8)->create();
    AcceptedAnswer::factory()->for($question)->labelled('Mango')->withPriorShare(0.2)->create();
    AcceptedAnswer::factory()->for($question)->labelled('Durian')->unmeasured()->create();

    expect(app(AnswerScorer::class)->priorSharesByKey($question))
        ->toEqualWithDelta(['vanilla' => 0.8 / 1.2, 'mango' => 0.2 / 1.2, 'durian' => 0.2 / 1.2], 1e-9);
});

it('splits the guesses evenly when nothing on a question has been measured', function () {
    $question = Question::factory()->create();
    AcceptedAnswer::factory()->count(4)->for($question)->unmeasured()->create();

    expect(array_values(app(AnswerScorer::class)->priorSharesByKey($question)))->toBe([0.25, 0.25, 0.25, 0.25]);
});

it('ranks the most common answers by prior share plus crowd answers', function () {
    $question = Question::factory()->create();
    foreach (['Vanilla' => 0.5, 'Pistachio' => 0.3, 'Mango' => 0.2] as $label => $share) {
        AcceptedAnswer::factory()->for($question)->labelled($label)->withPriorShare($share)->create();
    }
    DiveAnswer::factory()->count(100)->for($question)->answering('Pistachio')->create();

    $ranked = app(AnswerScorer::class)->mostCommonAnswers(collect([$question]), 2);

    expect($ranked)->toBe([$question->id => ['Pistachio', 'Vanilla']]);
});
