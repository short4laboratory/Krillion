<?php

namespace App\Console\Commands;

use App\Models\AcceptedAnswer;
use App\Services\QrankIndex;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

/**
 * Downloads the free offline popularity datasets into storage/app/datasets:
 *
 * - QRank (qrank.toolforge.org): long-term Wikimedia views per Wikidata item, ~125 MB gzipped CSV.
 *   The items already on our answer keys are indexed into `qrank_entries`.
 * - SUBTLEX-US (Ghent University): spoken-English word frequencies from film and TV subtitles.
 *
 * With neither --qrank nor --subtlex, both are synced. Files already downloaded are kept unless --force.
 */
#[Signature('krillion:sync-datasets {--qrank : Only QRank} {--subtlex : Only SUBTLEX-US} {--force : Download again even if present}')]
#[Description('Download the free QRank and SUBTLEX-US datasets used to measure popularity')]
class SyncDatasets extends Command
{
    private const int DOWNLOAD_TIMEOUT_SECONDS = 900;

    public function handle(QrankIndex $qrank): int
    {
        $both = ! $this->option('qrank') && ! $this->option('subtlex');
        $succeeded = true;

        if ($both || $this->option('qrank')) {
            $succeeded = $this->syncQrank($qrank) && $succeeded;
        }

        if ($both || $this->option('subtlex')) {
            $succeeded = $this->syncSubtlex() && $succeeded;
        }

        return $succeeded ? self::SUCCESS : self::FAILURE;
    }

    private function syncQrank(QrankIndex $qrank): bool
    {
        $path = config('services.qrank.path');

        if (! $this->download('QRank', config('services.qrank.url'), $path)) {
            return false;
        }

        $qids = AcceptedAnswer::query()->whereNotNull('wikidata_qid')->distinct()->pluck('wikidata_qid')->all();

        if ($qids === []) {
            $this->components->info('No answers have Wikidata items yet; krillion:fetch-popularity indexes QRank as it finds them.');

            return true;
        }

        $this->components->task('Indexing QRank for '.count($qids).' Wikidata items', function () use ($qrank, $qids, &$found): bool {
            $found = $qrank->index($qids);

            return true;
        });
        $this->components->info("{$found} of ".count($qids).' items have a QRank score.');

        return true;
    }

    private function syncSubtlex(): bool
    {
        $path = config('services.subtlex.path');

        if (is_file($path) && ! $this->option('force')) {
            $this->components->info('SUBTLEX-US is already downloaded.');

            return true;
        }

        $archive = "{$path}.download";

        if (! $this->download('SUBTLEX-US', config('services.subtlex.url'), $archive, force: true)) {
            return false;
        }

        $contents = str_starts_with((string) file_get_contents($archive, length: 2), 'PK')
            ? $this->firstZipEntry($archive)
            : file_get_contents($archive);
        File::delete($archive);

        if ($contents === null || $contents === false || ! str_contains(strtolower(strtok($contents, "\n")), 'freqcount')) {
            $this->components->error('The SUBTLEX-US download is not the expected word list (a Word and FREQcount table).');

            return false;
        }

        File::put($path, $contents);
        $this->components->info('SUBTLEX-US saved to '.$path);

        return true;
    }

    private function download(string $name, string $url, string $path, bool $force = false): bool
    {
        if (is_file($path) && ! $force && ! $this->option('force')) {
            $this->components->info("{$name} is already downloaded.");

            return true;
        }

        File::ensureDirectoryExists(dirname($path));
        $partial = "{$path}.part";

        try {
            $this->components->info("Downloading {$name} from {$url}");
            $response = Http::withUserAgent(config('services.wikipedia.user_agent'))
                ->timeout(self::DOWNLOAD_TIMEOUT_SECONDS)
                ->sink($partial)
                ->get($url);
        } catch (ConnectionException $exception) {
            File::delete($partial);
            $this->components->error("{$name} could not be downloaded: {$exception->getMessage()}");

            return false;
        }

        if (! $response->successful()) {
            File::delete($partial);
            $this->components->error("{$name} could not be downloaded (HTTP {$response->status()}).");

            return false;
        }

        File::move($partial, $path);

        return true;
    }

    /**
     * The first file in a zip archive, read with zlib alone (PHP's zip extension isn't always installed).
     */
    private function firstZipEntry(string $archive): ?string
    {
        $zip = (string) file_get_contents($archive);
        $endOfDirectory = strrpos($zip, "PK\x05\x06");

        if ($endOfDirectory === false) {
            return null;
        }

        $directoryOffset = unpack('V', $zip, $endOfDirectory + 16)[1];
        $entry = unpack('vmethod/x8/Vcompressed/x4/vnameLength', $zip, $directoryOffset + 10);
        $localOffset = unpack('V', $zip, $directoryOffset + 42)[1];
        $local = unpack('vnameLength/vextraLength', $zip, $localOffset + 26);
        $data = substr($zip, $localOffset + 30 + $local['nameLength'] + $local['extraLength'], $entry['compressed']);

        return match ($entry['method']) {
            0 => $data,
            8 => @gzinflate($data) ?: null,
            default => null,
        };
    }
}
