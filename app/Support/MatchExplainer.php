<?php

namespace App\Support;

use App\Models\Preference;
use App\Models\RecommendationItem;
use App\Models\Shoe;

/**
 * Turns the data the recommendation engine already stored (score breakdown, shoe snapshot,
 * preference snapshot) into plain-language text for the results page.
 *
 * It never changes a score and never invents a match: every sentence is built from a stored
 * ratio and a stored spec, and a missing spec is reported as "not listed".
 */
class MatchExplainer
{
    public const STATUS_LABELS = [
        'strong' => 'Strong match',
        'partial' => 'Partial match',
        'none' => 'Not a match',
        'unknown' => 'Not listed',
        'info' => 'For reference',
    ];

    private const LABELS = [
        'purpose' => 'Running purpose',
        'cushioning' => 'Cushioning',
        'weight' => 'Weight',
        'drop' => 'Heel drop',
        'carbon' => 'Carbon plate',
        'score' => 'Overall score',
    ];

    /** Criterion => field in the preference snapshot. */
    private const PREF_FIELD = [
        'purpose' => 'purpose',
        'cushioning' => 'cushioning',
        'weight' => 'weight_pref',
        'drop' => 'drop_pref',
        'carbon' => 'carbon_pref',
    ];

    /** Sentence pieces used in "Recommended because it ...". */
    private const FRAGMENTS = [
        'purpose' => 'is the kind of shoe you asked for',
        'cushioning' => 'has the cushioning you picked',
        'weight' => 'matches your weight preference',
        'drop' => 'matches your heel drop pick',
        'carbon' => 'follows your carbon plate choice',
    ];

    /** Everything a result card needs, so the Blade view stays free of logic. */
    public static function card(RecommendationItem $item, array $pref): array
    {
        $s = $item->shoe_snapshot ?? [];
        $live = $item->shoe;   // null when the shoe was deleted after the results were generated

        return [
            'id' => $item->id,
            'rank' => $item->ranking,
            'score' => (float) $item->matching_score,
            'percent' => (int) round($item->matching_score),
            'brand' => $s['brand'] ?? '',
            'model' => $s['model'] ?? '',
            'category' => $s['category'] ?? '',
            'category_tone' => Shoe::categoryTone($s['category'] ?? null),
            'price' => $s['msrp_idr'] ?? null,
            'specs' => self::specs($s),
            'image' => $live?->imageSrc(),
            'detail_url' => $live ? route('shoes.show', $live) : null,
            'store_url' => $live?->productLink(),
            'removed' => $item->shoe_id === null,
            'explain' => self::explain($pref, $s, $item->score_breakdown ?? []),
        ];
    }

    /** @return array<int, array{label: string, value: string}> */
    public static function specs(array $s): array
    {
        $dash = 'Not listed';

        return [
            ['label' => 'Weight', 'value' => isset($s['weight_g']) ? Shoe::num($s['weight_g']) . ' g' : $dash],
            ['label' => 'Heel drop', 'value' => isset($s['heel_drop_mm']) ? Shoe::num($s['heel_drop_mm']) . ' mm' : $dash],
            ['label' => 'Stack', 'value' => isset($s['stack_height_mm']) ? Shoe::num($s['stack_height_mm']) . ' mm' : $dash],
            ['label' => 'Carbon plate', 'value' => ! empty($s['has_carbon_plate']) ? 'Yes' : 'No'],
        ];
    }

    /**
     * @return array{summary: string, criteria: array<int, array>, skipped: array<int, string>}
     */
    public static function explain(array $pref, array $shoe, array $breakdown): array
    {
        $criteria = [];
        $fragments = [];
        $partial = [];
        $evaluated = 0;
        $hasUnknown = false;

        foreach ($breakdown as $b) {
            $key = $b['criterion'] ?? null;
            if ($key === null) {
                continue;
            }

            $ratio = (float) ($b['ratio'] ?? 0);
            [$status, $text] = self::judge($key, $ratio, $pref, $shoe);

            $criteria[] = [
                'key' => $key,
                'label' => self::LABELS[$key] ?? ucfirst($key),
                'status' => $status,
                'status_label' => self::STATUS_LABELS[$status],
                'text' => $text,
                'percent' => (int) round($ratio * 100),
            ];

            if ($key === 'score') {
                continue;   // a tie-breaker, not something the user asked for
            }

            $evaluated++;
            if ($status === 'strong') {
                $fragments[] = self::FRAGMENTS[$key] ?? 'fits your picks';
            } elseif ($status === 'partial') {
                $partial[] = strtolower(self::LABELS[$key] ?? $key);
            } elseif ($status === 'unknown') {
                $hasUnknown = true;
            }
        }

        // The hard filters already passed when the results were generated; confirm from the stored data.
        $limits = [];
        if (! empty($pref['max_budget_idr']) && isset($shoe['msrp_idr']) && $shoe['msrp_idr'] <= $pref['max_budget_idr']) {
            $limits[] = 'fits your budget';
        }
        if (! empty($pref['brand'])) {
            $limits[] = 'is from the brand you chose';
        }

        $skipped = [];
        foreach (self::PREF_FIELD as $criterion => $field) {
            if (($pref[$field] ?? null) === null) {
                $skipped[] = self::LABELS[$criterion];
            }
        }

        // ---- Summary sentence ----
        $reasons = array_merge($limits, $fragments);

        if ($evaluated === 0) {
            $summary = "You didn't pick any shoe traits, so shoes are simply ordered by overall score"
                . ($limits ? ' within your limits.' : '.');
        } elseif ($reasons) {
            $summary = 'Recommended because it ' . self::joinList($reasons) . '.';
        } else {
            $summary = "A looser match: it passes your filters but doesn't line up strongly with your other picks.";
        }

        if ($partial) {
            $summary .= " It's close on " . self::joinList($partial) . '.';
        }
        if ($hasUnknown) {
            $summary .= " Some specs aren't listed for this shoe, so they couldn't count toward the match.";
        }

        return ['summary' => $summary, 'criteria' => $criteria, 'skipped' => $skipped];
    }

    /** @return array{0: string, 1: string} status and sentence */
    private static function judge(string $key, float $ratio, array $pref, array $shoe): array
    {
        $status = $ratio >= 0.75 ? 'strong' : ($ratio > 0 ? 'partial' : 'none');

        switch ($key) {
            case 'purpose':
                $category = $shoe['category'] ?? 'this shoe';
                $wanted = strtolower(Shoe::categoryLabel($pref['purpose'] ?? ''));

                return [$status, match ($status) {
                    'strong' => "It's a {$category}, which is what you were after.",
                    'partial' => "It's a {$category}, a close cousin of the {$wanted} you picked.",
                    default => "It's a {$category}, not the {$wanted} you picked.",
                }];

            case 'cushioning':
                if (! isset($shoe['stack_height_mm'])) {
                    return [$ratio > 0 ? 'partial' : 'unknown', "Stack height isn't listed, so cushioning is judged by the shoe's category only."];
                }
                $n = Shoe::num($shoe['stack_height_mm']);
                $ph = Preference::PHRASES['cushioning'][$pref['cushioning'] ?? ''] ?? 'chosen';

                return [$status, match ($status) {
                    'strong' => "At {$n} mm of stack, it fits the {$ph} cushioning you picked.",
                    'partial' => "At {$n} mm of stack, it's close to the {$ph} cushioning you picked.",
                    default => "At {$n} mm of stack, it sits outside the {$ph} cushioning you picked.",
                }];

            case 'weight':
                if (! isset($shoe['weight_g'])) {
                    return ['unknown', "Weight isn't listed for this shoe, so it earned no credit here."];
                }
                $n = Shoe::num($shoe['weight_g']);
                $ph = Preference::PHRASES['weight_pref'][$pref['weight_pref'] ?? ''] ?? 'chosen';

                return [$status, match ($status) {
                    'strong' => "At {$n} g, it's in the {$ph} range you picked.",
                    'partial' => "At {$n} g, it's close to the {$ph} range you picked.",
                    default => "At {$n} g, it's outside the {$ph} range you picked.",
                }];

            case 'drop':
                if (! isset($shoe['heel_drop_mm'])) {
                    return ['unknown', "Heel drop isn't listed for this shoe, so it earned no credit here."];
                }
                $n = Shoe::num($shoe['heel_drop_mm']);
                $ph = Preference::PHRASES['drop_pref'][$pref['drop_pref'] ?? ''] ?? 'chosen';

                return [$status, match ($status) {
                    'strong' => "With a {$n} mm drop, it's in the {$ph} range you picked.",
                    'partial' => "With a {$n} mm drop, it's close to the {$ph} range you picked.",
                    default => "With a {$n} mm drop, it's outside the {$ph} range you picked.",
                }];

            case 'carbon':
                $has = ! empty($shoe['has_carbon_plate']);
                $text = $ratio >= 1
                    ? ($has ? 'It has a carbon plate, as you wanted.' : 'It has no carbon plate, as you wanted.')
                    : ($has ? "It has a carbon plate, but you'd rather skip one." : 'It has no carbon plate, and you wanted one.');

                return [$ratio >= 1 ? 'strong' : 'none', $text];

            default: // overall score
                if (! isset($shoe['score'])) {
                    return ['unknown', 'No overall score is listed for this shoe.'];
                }

                return ['info', "Overall score {$shoe['score']}/100, which also counts toward the match."];
        }
    }

    private static function joinList(array $items): string
    {
        $items = array_values($items);

        return match (count($items)) {
            0 => '',
            1 => $items[0],
            2 => $items[0] . ' and ' . $items[1],
            default => implode(', ', array_slice($items, 0, -1)) . ', and ' . end($items),
        };
    }
}
