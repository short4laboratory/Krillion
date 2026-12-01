<?php

namespace App\Models;

use Database\Factories\AcceptedAnswerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One correct answer on a question's answer key, plus how commonly people look it up.
 *
 * - key / alias_keys: normalized forms that match it ("bosnia" for Bosnia and Herzegovina)
 * - article: the Wikipedia article to measure, when the label alone would be ambiguous
 * - resolved_article / wikidata_qid: the Wikipedia article and Wikidata item it was measured by
 * - is_disambiguated: the article needed a different name than the answer ("Domestic turkey" for Turkey)
 * - sitelinks_count, qrank_score, median_monthly_views, subtlex_zipf: the raw popularity signals
   (median monthly views are also shown to players as evidence)
 * - salience_score / prior_share: how readily people think of it, and its share of the question's guesses
 *   before any player answers (all of a question's prior shares sum to 1; see SalienceModel)
 * - pageviews / dictionary_frequency / weight: the previous popularity measure (60-day views plus Datamuse),
 *   kept for comparison
 */
#[Fillable(['question_id', 'key', 'label', 'article', 'alias_keys', 'resolved_article', 'pageviews', 'dictionary_frequency', 'weight', 'wikidata_qid', 'is_disambiguated', 'sitelinks_count', 'qrank_score', 'median_monthly_views', 'subtlex_zipf', 'salience_score', 'prior_share', 'popularity_source', 'popularity_fetched_at'])]
class AcceptedAnswer extends Model
{
    /** @use HasFactory<AcceptedAnswerFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'alias_keys' => 'array',
            'pageviews' => 'integer',
            'dictionary_frequency' => 'float',
            'weight' => 'float',
            'is_disambiguated' => 'boolean',
            'sitelinks_count' => 'integer',
            'qrank_score' => 'integer',
            'median_monthly_views' => 'integer',
            'subtlex_zipf' => 'float',
            'salience_score' => 'float',
            'prior_share' => 'float',
            'popularity_fetched_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Question, $this>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Every normalized form that counts as this answer.
     *
     * @return list<string>
     */
    public function matchKeys(): array
    {
        return [$this->key, ...($this->alias_keys ?? [])];
    }
}
