<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * QRank: long-term views of every Wikidata item across all Wikimedia projects, from the free weekly dump
 * at qrank.toolforge.org. The dump is ~125 MB, so only the items on our answer keys are copied into the
 * `qrank_entries` table, and lookups read from there.
 */
class QrankIndex
{
    private const int UPSERT_CHUNK = 5_000;

    public function isAvailable(): bool
    {
        return is_file($this->path());
    }

    /**
     * Copy the given items' scores from the dump into `qrank_entries`, reading it once. Returns how many
     * were found; items with no views at all aren't in the dump.
     *
     * @param  list<string>  $qids
     */
    public function index(array $qids): int
    {
        $wanted = array_fill_keys($qids, true);

        if ($wanted === [] || ! $this->isAvailable()) {
            return 0;
        }

        $handle = gzopen($this->path(), 'rb');
        $found = [];

        while (count($wanted) > 0 && ($line = gzgets($handle)) !== false) {
            $comma = strpos($line, ',');
            $qid = $comma === false ? '' : substr($line, 0, $comma);

            if (isset($wanted[$qid])) {
                $found[] = ['qid' => $qid, 'score' => (int) substr($line, $comma + 1)];
                unset($wanted[$qid]);
            }
        }

        gzclose($handle);

        foreach (array_chunk($found, self::UPSERT_CHUNK) as $chunk) {
            DB::table('qrank_entries')->upsert($chunk, ['qid'], ['score']);
        }

        return count($found);
    }

    /**
     * Indexed scores for the given items.
     *
     * @param  list<string>  $qids
     * @return array<string, int>
     */
    public function scores(array $qids): array
    {
        return collect($qids)->unique()->chunk(500)->flatMap(
            fn ($chunk) => DB::table('qrank_entries')->whereIn('qid', $chunk->values())->pluck('score', 'qid')
        )->map(fn (mixed $score): int => (int) $score)->all();
    }

    private function path(): string
    {
        return config('services.qrank.path');
    }
}
