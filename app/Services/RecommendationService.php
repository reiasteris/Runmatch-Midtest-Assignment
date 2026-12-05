<?php

namespace App\Services;

use App\Models\Preference;
use App\Models\Shoe;

/**
 * Transparent, rule-based recommendation engine (no machine learning).
 *
 * Step 1  HARD FILTERS  : maximum budget and preferred brand remove shoes completely.
 * Step 2  SCORING       : each remaining shoe is scored 0..1 on every criterion the user
 *                         actually chose. Criteria set to "Any" are skipped.
 * Step 3  NORMALISATION : the weights of the active criteria are rescaled to add up to 100,
 *                         so the final matching score is always 0..100.
 * Step 4  RANKING       : highest score first (ties: higher dataset score, then model name).
 *
 * A missing (NULL) spec on a shoe always scores 0 for that criterion: it is never a match.
 */
class RecommendationService
{
    /** Base weights. Only the active criteria are used, rescaled to 100. */
    public const WEIGHTS = [
        'purpose' => 35,
        'cushioning' => 20,
        'weight' => 15,
        'drop' => 15,
        'carbon' => 10,
        'score' => 5,
    ];

    public const LABELS = [
        'purpose' => 'Running purpose',
        'cushioning' => 'Cushioning level',
        'weight' => 'Weight',
        'drop' => 'Heel drop',
        'carbon' => 'Carbon plate',
        'score' => 'Overall score',
    ];

    /** How many shoes are stored and shown per recommendation. */
    public const LIMIT = 10;

    /** Categories that earn half credit when the exact category is not available. */
    private const RELATED = [
        'Racing' => ['Speed Trainer'],
        'Speed Trainer' => ['Racing', 'Daily Trainer'],
        'Daily Trainer' => ['Speed Trainer', 'Max Cushion', 'Stability'],
        'Max Cushion' => ['Daily Trainer', 'Stability'],
        'Stability' => ['Daily Trainer', 'Max Cushion'],
        'Trail' => [],
    ];

    /** Typical cushioning level of a category (Trail is unknown, so it is left out). */
    private const CATEGORY_CUSHION = [
        'Max Cushion' => 'high',
        'Daily Trainer' => 'medium',
        'Stability' => 'medium',
        'Speed Trainer' => 'low',
        'Racing' => 'low',
    ];

    private const CUSHION_LADDER = ['low', 'medium', 'high'];
    private const WEIGHT_LADDER = ['light', 'medium', 'heavy'];
    private const DROP_LADDER = ['low', 'medium', 'high'];

    // ---- Band helpers (thresholds are mirrored in the labels of App\Models\Preference) ----

    public static function stackBand(?float $mm): ?string
    {
        if ($mm === null) {
            return null;
        }

        return $mm < 38 ? 'low' : ($mm < 42 ? 'medium' : 'high');
    }

    public static function weightBand(?float $g): ?string
    {
        if ($g === null) {
            return null;
        }

        return $g < 230 ? 'light' : ($g < 280 ? 'medium' : 'heavy');
    }

    public static function dropBand(?float $mm): ?string
    {
        if ($mm === null) {
            return null;
        }

        return $mm <= 6 ? 'low' : ($mm <= 8 ? 'medium' : 'high');
    }

    // ---- Main entry point ----

    /**
     * @return array{items: array<int, array>, candidate_count: int, total_shoes: int, filtered_out: int}
     */
    public function generate(Preference $preference): array
    {
        $totalShoes = Shoe::count();

        $query = Shoe::with('brand');

        // HARD FILTERS
        if ($preference->max_budget_idr !== null) {
            // shoes without a price cannot be confirmed to fit the budget, so they are excluded
            $query->whereNotNull('msrp_idr')->where('msrp_idr', '<=', $preference->max_budget_idr);
        }
        if ($preference->brand_id !== null) {
            $query->where('brand_id', $preference->brand_id);
        }

        $candidates = $query->get();

        $active = $this->activeCriteria($preference);
        $totalWeight = array_sum(array_intersect_key(self::WEIGHTS, array_flip($active)));

        $rows = [];
        foreach ($candidates as $shoe) {
            $rows[] = $this->evaluate($shoe, $preference, $active, $totalWeight);
        }

        usort($rows, function ($a, $b) {
            return [$b['matching_score'], $b['shoe']->score ?? 0, $a['shoe']->model]
                <=> [$a['matching_score'], $a['shoe']->score ?? 0, $b['shoe']->model];
        });

        return [
            'items' => array_slice($rows, 0, self::LIMIT),
            'candidate_count' => count($rows),
            'total_shoes' => $totalShoes,
            'filtered_out' => $totalShoes - count($rows),
        ];
    }

    /** Criteria the user chose (plus the overall score, which always applies). */
    private function activeCriteria(Preference $p): array
    {
        $active = [];
        if ($p->purpose !== null) {
            $active[] = 'purpose';
        }
        if ($p->cushioning !== null) {
            $active[] = 'cushioning';
        }
        if ($p->weight_pref !== null) {
            $active[] = 'weight';
        }
        if ($p->drop_pref !== null) {
            $active[] = 'drop';
        }
        if ($p->carbon_pref !== null) {
            $active[] = 'carbon';
        }
        $active[] = 'score';

        return $active;
    }

    private function evaluate(Shoe $shoe, Preference $p, array $active, int $totalWeight): array
    {
        $earned = 0.0;
        $breakdown = [];

        foreach ($active as $key) {
            [$ratio, $note] = $this->scoreCriterion($key, $shoe, $p);

            $effectiveWeight = self::WEIGHTS[$key] / $totalWeight * 100;   // rescaled to 100
            $points = $effectiveWeight * $ratio;
            $earned += $points;

            $breakdown[] = [
                'criterion' => $key,
                'label' => self::LABELS[$key],
                'weight' => round($effectiveWeight, 1),
                'ratio' => round($ratio, 2),
                'points' => round($points, 1),
                'note' => $note,
            ];
        }

        return [
            'shoe' => $shoe,
            'matching_score' => round(max(0, min(100, $earned)), 1),
            'breakdown' => $breakdown,
            'snapshot' => $this->snapshot($shoe),
        ];
    }

    /** @return array{0: float, 1: string} ratio 0..1 and a human-readable note */
    private function scoreCriterion(string $key, Shoe $shoe, Preference $p): array
    {
        switch ($key) {
            case 'purpose':
                if ($shoe->category === $p->purpose) {
                    return [1.0, "Category is {$shoe->category}, exactly what you wanted."];
                }
                if (in_array($shoe->category, self::RELATED[$p->purpose] ?? [], true)) {
                    return [0.5, "Category is {$shoe->category}, related to {$p->purpose} (half credit)."];
                }

                return [0.0, "Category is {$shoe->category}, not {$p->purpose}."];

            case 'cushioning':
                $stackBand = self::stackBand($shoe->stack_height_mm);
                $stackRatio = $this->ladderRatio($stackBand, $p->cushioning, self::CUSHION_LADDER);
                $catLevel = self::CATEGORY_CUSHION[$shoe->category] ?? null;

                if ($catLevel === null) {
                    $ratio = $stackRatio;   // Trail: only stack height can be used
                } else {
                    $catRatio = $this->ladderRatio($catLevel, $p->cushioning, self::CUSHION_LADDER);
                    $ratio = 0.6 * $stackRatio + 0.4 * $catRatio;   // 60% stack height, 40% category
                }
                $stackText = $stackBand === null
                    ? 'Stack height unknown (no credit for it)'
                    : "Stack {$shoe->stack_height_mm} mm = {$stackBand}";

                return [$ratio, "{$stackText}; wanted {$p->cushioning} cushioning."];

            case 'weight':
                $band = self::weightBand($shoe->weight_g);
                $text = $band === null ? 'Weight unknown (no credit)' : "{$shoe->weight_g} g = {$band}";

                return [$this->ladderRatio($band, $p->weight_pref, self::WEIGHT_LADDER), "{$text}; wanted {$p->weight_pref}."];

            case 'drop':
                $band = self::dropBand($shoe->heel_drop_mm);
                $text = $band === null ? 'Heel drop unknown (no credit)' : "{$shoe->heel_drop_mm} mm = {$band}";

                return [$this->ladderRatio($band, $p->drop_pref, self::DROP_LADDER), "{$text}; wanted {$p->drop_pref}."];

            case 'carbon':
                $has = (bool) $shoe->has_carbon_plate;
                $want = $p->carbon_pref === 'yes';

                return [
                    $has === $want ? 1.0 : 0.0,
                    ($has ? 'Has a carbon plate' : 'No carbon plate') . '; you wanted ' . ($want ? 'one.' : 'none.'),
                ];

            default: // 'score'
                if ($shoe->score === null) {
                    return [0.0, 'No overall score available.'];
                }

                return [$shoe->score / 100, "Overall score {$shoe->score}/100 (small tie-breaking weight)."];
        }
    }

    /** Exact band = 1, neighbouring band = 0.5, otherwise (or unknown) = 0. */
    private function ladderRatio(?string $shoeLevel, ?string $wanted, array $ladder): float
    {
        if ($shoeLevel === null || $wanted === null) {
            return 0.0;
        }

        $distance = abs(array_search($shoeLevel, $ladder, true) - array_search($wanted, $ladder, true));

        return match ($distance) {
            0 => 1.0,
            1 => 0.5,
            default => 0.0,
        };
    }

    /** Copy of the shoe data stored with the history so later edits do not change old results. */
    private function snapshot(Shoe $shoe): array
    {
        return [
            'brand' => $shoe->brand->name,
            'model' => $shoe->model,
            'category' => $shoe->category,
            'weight_g' => $shoe->weight_g,
            'heel_drop_mm' => $shoe->heel_drop_mm,
            'stack_height_mm' => $shoe->stack_height_mm,
            'has_carbon_plate' => $shoe->has_carbon_plate,
            'score' => $shoe->score,
            'msrp_idr' => $shoe->msrp_idr,
        ];
    }
}
