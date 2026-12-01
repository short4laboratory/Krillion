# Krillion scoring: how answers are weighed

Each answer is scored in three stages. Stage 1 runs offline, in `krillion:fetch-popularity`. Stages 2 and 3 run each time someone answers.

## Stage 1: Prior share (`app/Services/SalienceModel.php`)

Every answer gets up to four free popularity signals:

| Signal | Weight | Source |
|---|---|---|
| QRank (long-term views across all Wikimedia projects) | 0.35 | local dump |
| Wikidata sitelinks (how many wikis have the article) | 0.30 | Wikidata API |
| Spoken frequency, Zipf (film/TV subtitles) | 0.20 | local SUBTLEX-US |
| Median monthly views (last 12 months, English Wikipedia) | 0.15 | page-view API |

1. The three Wikimedia counts are log-transformed (Zipf is already logarithmic). Each signal is then z-scored within the question, clamped to ±3.
2. **Salience** is the weighted average of the z-scores. When a signal is missing, the remaining weights are renormalized.
   - If the article needed a different title (for example Turkey → "Domestic turkey"), the Zipf weight is multiplied by 0.35.
   - If no article was found, salience is a 70/30 blend of the question's 10th-percentile salience and the Zipf z-score, capped at the 40th percentile. If there is no data at all, salience is the 5th percentile.
3. Salience is re-standardized to unit spread (averaging z-scores shrinks it), then goes through a **softmax** with temperature τ = 0.75. The result is each answer's `prior_share`, and the shares on a question add up to 1.

## Stage 2: Crowd blending (`app/Services/AnswerScorer.php`)

```
P_eff = (M · prior_share + d · c') / (M + d · N')        M = max(60, 3 · K)
```

- `c'` is how many earlier dives gave this answer. `N'` is the total number of earlier answers to the question.
- The prior counts as M imaginary divers: 60 on small keys, 3 per answer on keys over 20.
- d ramps linearly from 0.5 (no answers yet) to 1.0 (30+ answers), so there is no jump at 30.
- Only earlier dives count, so the first person to find an answer gets full rarity.
- Your own earlier dives count as other divers too.

## Stage 3: Points

```
top3  = mean of the three highest P_eff on the question
R     = max(1, top3 / max(P_eff, 1e-7))
Rmax  = min(100, max(12, 1.2 · K))                    K = number of answers on the key
r     = 0.75 · ln R / ln Rmax  +  0.25 · rank / (K − 1)  (rank 0 = most common; ties averaged)
        the most common answer(s), including ties, are forced to r = 0
points = 10 + 90 · r^0.65, rounded to the nearest 10, clamped to 10–100
```

| Points | Tier | Fish class |
|---|---|---|
| 10 | Common | Schooler |
| 20–30 | Uncommon | Reef Dweller |
| 40–50 | Rare | Drifter |
| 60–70 | Epic | Lanternfish |
| 80–90 | Legendary | Anglerfish |
| 100 | Mythic | Snailfish |

## Tuning knobs

| Constant | Value | Effect |
|---|---|---|
| `SalienceModel::SOFTMAX_TEMPERATURE` | 0.75 | Lower values give the favourites more of the share |
| `AnswerScorer::PRIOR_STRENGTH` / `PRIOR_STRENGTH_PER_ANSWER` | 60 / 3 | Higher values make repeats lower scores more slowly |
| `AnswerScorer::CROWD_WARMUP_THRESHOLD` / `WARMUP_COUNT_DAMPING` | 30 / 0.5 | How hard early answers are damped |
| `AnswerScorer::GENEROSITY_CURVE` | 0.65 | Lower values push more answers toward 100 |
| `AnswerScorer::RATIO_BLEND_WEIGHT` / `PERCENTILE_BLEND_WEIGHT` | 0.75 / 0.25 | How much rarity ratio vs. rank position counts |

## Worked example (from the tests)

The prior shares are Vanilla 0.70, Bosnia 0.15, Pistachio 0.12 and Liechtenstein 0.03. They score **10 / 50 / 60 / 100**.
