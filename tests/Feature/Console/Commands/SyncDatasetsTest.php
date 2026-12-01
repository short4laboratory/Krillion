<?php

use App\Models\AcceptedAnswer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * A zip archive holding one deflated file, like the SUBTLEX-US download.
 */
function zipOf(string $name, string $contents): string
{
    $data = gzdeflate($contents);
    $crc = crc32($contents);
    $local = pack('VvvvvvVVVvv', 0x04034B50, 20, 0, 8, 0, 0, $crc, strlen($data), strlen($contents), strlen($name), 0).$name.$data;
    $central = pack('VvvvvvvVVVvvvvvVV', 0x02014B50, 20, 20, 0, 8, 0, 0, $crc, strlen($data), strlen($contents), strlen($name), 0, 0, 0, 0, 0, 0).$name;

    return $local.$central.pack('VvvvvVVv', 0x06054B50, 0, 0, 1, 1, strlen($central), strlen($local), 0);
}

beforeEach(function () {
    $this->directory = storage_path('framework/testing/datasets-'.uniqid());
    config([
        'services.qrank.url' => 'https://qrank.test/qrank.csv.gz',
        'services.qrank.path' => "{$this->directory}/qrank.csv.gz",
        'services.subtlex.url' => 'https://subtlex.test/subtlexus2.zip',
        'services.subtlex.path' => "{$this->directory}/subtlex_us.tsv",
    ]);
});

afterEach(fn () => File::deleteDirectory($this->directory));

it('downloads QRank and indexes the Wikidata items on our answer keys', function () {
    AcceptedAnswer::factory()->create(['wikidata_qid' => 'Q897']);
    Http::fake(['qrank.test/*' => Http::response(gzencode("Entity,QRank\nQ5,4942956499\nQ897,1200000\n"))]);

    $this->artisan('krillion:sync-datasets', ['--qrank' => true])
        ->expectsOutputToContain('1 of 1 items have a QRank score')
        ->assertSuccessful();

    expect(is_file(config('services.qrank.path')))->toBeTrue()
        ->and(DB::table('qrank_entries')->pluck('score', 'qid')->all())->toBe(['Q897' => 1_200_000]);
});

it('downloads SUBTLEX-US and unpacks its word list', function () {
    $words = "Word\tFREQcount\tCDcount\nthe\t1501908\t8388\n";
    Http::fake(['subtlex.test/*' => Http::response(zipOf('SUBTLEXus74286wordstextversion.txt', $words))]);

    $this->artisan('krillion:sync-datasets', ['--subtlex' => true])->assertSuccessful();

    expect(File::get(config('services.subtlex.path')))->toBe($words);
});

it('rejects a SUBTLEX-US download that is not the word list', function () {
    Http::fake(['subtlex.test/*' => Http::response('<html>Not found</html>')]);

    $this->artisan('krillion:sync-datasets', ['--subtlex' => true])
        ->expectsOutputToContain('not the expected word list')
        ->assertFailed();

    expect(is_file(config('services.subtlex.path')))->toBeFalse();
});

it('keeps datasets already downloaded unless forced', function () {
    File::ensureDirectoryExists($this->directory);
    File::put(config('services.qrank.path'), gzencode("Entity,QRank\n"));
    File::put(config('services.subtlex.path'), "Word\tFREQcount\n");
    Http::fake();

    $this->artisan('krillion:sync-datasets')->assertSuccessful();

    Http::assertNothingSent();
});

it('reports a failed download', function () {
    Http::fake(['qrank.test/*' => Http::response('Unavailable', 503)]);

    $this->artisan('krillion:sync-datasets', ['--qrank' => true])
        ->expectsOutputToContain('could not be downloaded (HTTP 503)')
        ->assertFailed();
});
