<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Everyday spoken-English word frequency from SUBTLEX-US (51 million words of film and TV subtitles),
 * on the Zipf scale: about 1 for words almost never said, up to 7 for "the" and "you".
 *
 * The word list is read from the local file `krillion:sync-datasets` downloads, once per process.
 */
class SubtlexFrequencyService
{
    /**
     * Words skipped when measuring a phrase, so "Bosnia and Herzegovina" is measured by its names.
     *
     * @var list<string>
     */
    public const array STOPWORDS = ['the', 'of', 'a', 'an', 'in', 'on', 'and', 'or', 'de', 'la', 'le'];

    /**
     * @var array<string, float>|null
     */
    private ?array $zipfByWord = null;

    /**
     * Zipf value for a word that never appears in the corpus (Laplace-smoothed zero).
     */
    private float $unseenZipf = 1.0;

    public function isAvailable(): bool
    {
        return is_file($this->path());
    }

    /**
     * Zipf frequency of an answer. A phrase is no more common than its rarest content word, so it scores
     * the lowest of its words; words missing from the corpus count as never said. Null when none of its
     * words is in the corpus, or the word list hasn't been downloaded.
     */
    public function zipf(string $text): ?float
    {
        $words = $this->words();
        $tokens = array_values(array_diff(
            preg_split('/[^a-z0-9\']+/', Str::lower(Str::ascii($text)), flags: PREG_SPLIT_NO_EMPTY),
            self::STOPWORDS,
        ));

        $known = array_filter($tokens, fn (string $token): bool => isset($words[$token]));

        if ($known === []) {
            return null;
        }

        return min(array_map(fn (string $token): float => $words[$token] ?? $this->unseenZipf, $tokens));
    }

    /**
     * @return array<string, float>
     */
    private function words(): array
    {
        if ($this->zipfByWord !== null) {
            return $this->zipfByWord;
        }

        if (! $this->isAvailable()) {
            return $this->zipfByWord = [];
        }

        $handle = fopen($this->path(), 'r');
        $header = array_map(fn (string $column): string => Str::lower(trim($column)), fgetcsv($handle, separator: "\t", escape: ''));
        $wordColumn = array_search('word', $header, true);
        $countColumn = array_search('freqcount', $header, true);
        $counts = [];

        while (($row = fgetcsv($handle, separator: "\t", escape: '')) !== false) {
            if (isset($row[$wordColumn], $row[$countColumn])) {
                $word = Str::lower(trim($row[$wordColumn]));
                $counts[$word] = ($counts[$word] ?? 0) + (int) $row[$countColumn];
            }
        }

        fclose($handle);

        // Van Heuven et al. (2014): Zipf = log10((count + 1) / (corpus millions + word types in millions)) + 3.
        $denominator = (array_sum($counts) + count($counts)) / 1_000_000;
        $this->unseenZipf = log10(1 / max($denominator, PHP_FLOAT_EPSILON)) + 3;

        return $this->zipfByWord = array_map(fn (int $count): float => log10(($count + 1) / $denominator) + 3, $counts);
    }

    private function path(): string
    {
        return config('services.subtlex.path');
    }
}
