<?php

namespace App\Services;

/**
 * Turns an answer key's raw popularity signals into a prior: each answer's share of the guesses
 * players would make before anyone has played, summing to 1 across the question.
 *
 * 1. Heavy-tailed signals are log-transformed, then standardized within the question (z-scores,
 *    clamped to ±3 so one outlier can't stretch the whole scale).
 * 2. The z-scores are blended into one salience score, re-weighting over whichever signals an answer has.
 * 3. Answers with no Wikipedia/Wikidata match are usually the most obscure on a curated key, so they
 *    are placed in the question's rare tail (10th or 5th percentile) rather than at the median.
 * 4. A softmax turns salience into shares; a lower temperature makes the favourites take more of them.
 */
class SalienceModel
{
    /**
     * How much each standardized signal counts toward salience.
     *
     * @var array<string, float>
     */
    public const array SIGNAL_WEIGHTS = [
        'qrank' => 0.35,
        'sitelinks' => 0.30,
        'monthly_views' => 0.15,
        'zipf' => 0.20,
    ];

    /**
     * Signals that come from Wikipedia or Wikidata; an answer with none of them has no Wikimedia match.
     *
     * @var list<string>
     */
    public const array WIKIMEDIA_SIGNALS = ['qrank', 'sitelinks', 'monthly_views'];

    /**
     * When an answer's article needed disambiguating ("Domestic turkey"), much of the word's everyday
     * frequency belongs to its other meanings, so word frequency counts for only this much of its usual
     * weight. (Scaling the Zipf value itself would make it the rarest word on the key: a penalty, not a dampener.)
     */
    public const float DISAMBIGUATED_ZIPF_MULTIPLIER = 0.35;

    public const float SOFTMAX_TEMPERATURE = 0.75;

    private const float Z_SCORE_LIMIT = 3.0;

    private const float MIN_DEVIATION = 1e-6;

    /**
     * An unmatched answer known to SUBTLEX-US: mostly the rare tail, nudged by how everyday the word is,
     * but never above this percentile.
     */
    private const float SUBTLEX_ONLY_PERCENTILE = 0.10;

    private const float SUBTLEX_ONLY_TAIL_WEIGHT = 0.70;

    private const float SUBTLEX_ONLY_CEILING_PERCENTILE = 0.40;

    /**
     * An answer no source knows at all sits this far down the question's matched answers.
     */
    private const float UNKNOWN_PERCENTILE = 0.05;

    /**
     * @param  array<string, array{qrank: ?int, sitelinks: ?int, monthly_views: ?int, zipf: ?float, is_disambiguated: bool}>  $signalsByKey
     * @return array<string, array{salience: float, prior_share: float, source: string}>
     */
    public function priors(array $signalsByKey): array
    {
        if ($signalsByKey === []) {
            return [];
        }

        $transformed = array_map($this->transform(...), $signalsByKey);
        $matched = array_filter($transformed, fn (array $signals): bool => $this->isWikimediaMatch($signals));
        $statistics = $this->statistics($matched);

        $salience = [];
        $sources = [];

        foreach ($matched as $key => $signals) {
            $salience[$key] = $this->blend($signals, $statistics);
            $sources[$key] = count(array_filter(
                self::WIKIMEDIA_SIGNALS,
                fn (string $signal): bool => $signals[$signal] !== null,
            )) === count(self::WIKIMEDIA_SIGNALS) ? 'wikimedia_full' : 'wikimedia_partial';
        }

        $salience = $this->restandardize($salience);
        $matchedSalience = array_values($salience);
        sort($matchedSalience);
        $allZipf = $matchedSalience === [] ? ($this->statistics($transformed)['zipf'] ?? null) : null;

        foreach (array_diff_key($transformed, $matched) as $key => $signals) {
            if ($matchedSalience === []) {
                $salience[$key] = $signals['zipf'] !== null && $allZipf !== null ? $this->zScore($signals['zipf'], $allZipf) : 0.0;
                $sources[$key] = $signals['zipf'] === null ? 'fallback_tail' : 'subtlex_only';
            } elseif ($signals['zipf'] !== null && isset($statistics['zipf'])) {
                $tail = self::percentile($matchedSalience, self::SUBTLEX_ONLY_PERCENTILE);
                $blended = self::SUBTLEX_ONLY_TAIL_WEIGHT * $tail
                    + (1 - self::SUBTLEX_ONLY_TAIL_WEIGHT) * $this->zScore($signals['zipf'], $statistics['zipf']);
                $salience[$key] = min($blended, self::percentile($matchedSalience, self::SUBTLEX_ONLY_CEILING_PERCENTILE));
                $sources[$key] = 'subtlex_only';
            } else {
                $salience[$key] = self::percentile($matchedSalience, self::UNKNOWN_PERCENTILE);
                $sources[$key] = 'fallback_tail';
            }
        }

        $shares = self::softmax($salience, self::SOFTMAX_TEMPERATURE);

        return array_map(fn (string $key): array => [
            'salience' => $salience[$key],
            'prior_share' => $shares[$key],
            'source' => $sources[$key],
        ], array_combine(array_keys($signalsByKey), array_keys($signalsByKey)));
    }

    /**
     * Value at a fraction (0–1) of the way through sorted values, interpolating between neighbours.
     *
     * @param  list<float>  $sortedValues
     */
    public static function percentile(array $sortedValues, float $fraction): float
    {
        $position = $fraction * (count($sortedValues) - 1);
        $lower = (int) floor($position);
        $upper = (int) ceil($position);

        return $sortedValues[$lower] + ($sortedValues[$upper] - $sortedValues[$lower]) * ($position - $lower);
    }

    /**
     * @param  array<string, float>  $scores
     * @return array<string, float>
     */
    public static function softmax(array $scores, float $temperature): array
    {
        $highest = max($scores);
        $exponentials = array_map(fn (float $score): float => exp(($score - $highest) / $temperature), $scores);
        $total = array_sum($exponentials);

        return array_map(fn (float $exponential): float => $exponential / $total, $exponentials);
    }

    /**
     * Rescale blended salience back to unit spread: averaging partly correlated z-scores shrinks it,
     * which would otherwise act like a higher softmax temperature.
     *
     * @param  array<string, float>  $salience
     * @return array<string, float>
     */
    private function restandardize(array $salience): array
    {
        if (count($salience) < 2) {
            return $salience;
        }

        $mean = array_sum($salience) / count($salience);
        $variance = array_sum(array_map(fn (float $value): float => ($value - $mean) ** 2, $salience)) / count($salience);
        $deviation = sqrt($variance);

        if ($deviation <= self::MIN_DEVIATION) {
            return $salience;
        }

        return array_map(
            fn (float $value): float => max(-self::Z_SCORE_LIMIT, min(self::Z_SCORE_LIMIT, ($value - $mean) / $deviation)),
            $salience,
        );
    }

    /**
     * Log-transform the heavy-tailed Wikimedia counts; Zipf is already logarithmic.
     *
     * @param  array{qrank: ?int, sitelinks: ?int, monthly_views: ?int, zipf: ?float, is_disambiguated: bool}  $signals
     * @return array{qrank: ?float, sitelinks: ?float, monthly_views: ?float, zipf: ?float, is_disambiguated: bool}
     */
    private function transform(array $signals): array
    {
        $logOf = fn (?int $value): ?float => $value === null ? null : log(1 + $value);

        return [
            'qrank' => $logOf($signals['qrank']),
            'sitelinks' => $logOf($signals['sitelinks']),
            'monthly_views' => $logOf($signals['monthly_views']),
            'zipf' => $signals['zipf'],
            'is_disambiguated' => $signals['is_disambiguated'],
        ];
    }

    /**
     * @param  array<string, float|bool|null>  $signals
     */
    private function isWikimediaMatch(array $signals): bool
    {
        foreach (self::WIKIMEDIA_SIGNALS as $signal) {
            if ($signals[$signal] !== null) {
                return true;
            }
        }

        return false;
    }

    /**
     * Mean and standard deviation of each signal across the answers that have it.
     *
     * @param  array<string, array<string, float|bool|null>>  $answers
     * @return array<string, array{mean: float, deviation: float}>
     */
    private function statistics(array $answers): array
    {
        $statistics = [];

        foreach (array_keys(self::SIGNAL_WEIGHTS) as $signal) {
            $values = array_values(array_filter(array_column($answers, $signal), fn (?float $value): bool => $value !== null));

            if ($values === []) {
                continue;
            }

            $mean = array_sum($values) / count($values);
            $variance = array_sum(array_map(fn (float $value): float => ($value - $mean) ** 2, $values)) / count($values);
            $statistics[$signal] = ['mean' => $mean, 'deviation' => sqrt($variance)];
        }

        return $statistics;
    }

    /**
     * Weighted mean of an answer's z-scores, over the signals it has.
     *
     * @param  array{qrank: ?float, sitelinks: ?float, monthly_views: ?float, zipf: ?float, is_disambiguated: bool}  $signals
     * @param  array<string, array{mean: float, deviation: float}>  $statistics
     */
    private function blend(array $signals, array $statistics): float
    {
        $weighted = 0.0;
        $totalWeight = 0.0;

        foreach (self::SIGNAL_WEIGHTS as $signal => $weight) {
            if ($signal === 'zipf' && $signals['is_disambiguated']) {
                $weight *= self::DISAMBIGUATED_ZIPF_MULTIPLIER;
            }

            if ($signals[$signal] !== null && isset($statistics[$signal])) {
                $weighted += $weight * $this->zScore($signals[$signal], $statistics[$signal]);
                $totalWeight += $weight;
            }
        }

        return $totalWeight > 0 ? $weighted / $totalWeight : 0.0;
    }

    /**
     * @param  array{mean: float, deviation: float}  $statistics
     */
    private function zScore(float $value, array $statistics): float
    {
        $z = ($value - $statistics['mean']) / max($statistics['deviation'], self::MIN_DEVIATION);

        return max(-self::Z_SCORE_LIMIT, min(self::Z_SCORE_LIMIT, $z));
    }
}
