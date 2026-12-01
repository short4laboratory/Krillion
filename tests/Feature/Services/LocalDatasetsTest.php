<?php

use App\Services\QrankIndex;
use App\Services\SubtlexFrequencyService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->directory = storage_path('framework/testing/datasets-'.uniqid());
    File::ensureDirectoryExists($this->directory);
    config([
        'services.qrank.path' => "{$this->directory}/qrank.csv.gz",
        'services.subtlex.path' => "{$this->directory}/subtlex_us.tsv",
    ]);
});

afterEach(fn () => File::deleteDirectory($this->directory));

describe('SUBTLEX-US', function () {
    beforeEach(function () {
        File::put(config('services.subtlex.path'), implode("\n", [
            "Word\tFREQcount\tCDcount",
            "the\t999000\t8000",
            "cat\t9999\t3000",
            "turkey\t999\t500",
            "panda\t99\t40",
            "red\t9999\t3000",
            '',
        ]));
    });

    it('measures a word on the Zipf scale', function () {
        // (9,999 + 1) / (1,020,096 tokens + 5 word types, in millions), then log10 + 3.
        expect(app(SubtlexFrequencyService::class)->zipf('Cat'))->toEqualWithDelta(log10(10_000 / 1.020101) + 3, 1e-6);
    });

    it('scores a phrase by its rarest content word, ignoring stopwords', function () {
        $subtlex = app(SubtlexFrequencyService::class);

        expect($subtlex->zipf('The Red Panda'))->toBe($subtlex->zipf('panda'))
            ->and($subtlex->zipf('Red Wombat'))->toBeLessThan($subtlex->zipf('panda'));
    });

    it('has no frequency for words outside the corpus, or before it is downloaded', function () {
        expect(app(SubtlexFrequencyService::class)->zipf('Liechtenstein'))->toBeNull();

        File::delete(config('services.subtlex.path'));

        expect(app(SubtlexFrequencyService::class)->isAvailable())->toBeFalse()
            ->and(app(SubtlexFrequencyService::class)->zipf('Cat'))->toBeNull();
    });
});

describe('QRank', function () {
    it('indexes only the requested items from the dump and reads their scores', function () {
        File::put(config('services.qrank.path'), gzencode("Entity,QRank\nQ5,4942956499\nQ897,1200000\nQ848706,350000\nQ42,90000\n"));
        $qrank = app(QrankIndex::class);

        expect($qrank->index(['Q897', 'Q848706', 'Q404']))->toBe(2)
            ->and(DB::table('qrank_entries')->count())->toBe(2)
            ->and($qrank->scores(['Q897', 'Q848706', 'Q404']))->toEqual(['Q897' => 1_200_000, 'Q848706' => 350_000]);
    });

    it('does nothing before the dump is downloaded', function () {
        expect(app(QrankIndex::class)->isAvailable())->toBeFalse()
            ->and(app(QrankIndex::class)->index(['Q897']))->toBe(0);
    });
});
