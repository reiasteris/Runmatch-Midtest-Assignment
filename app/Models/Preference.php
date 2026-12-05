<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Preference extends Model
{
    // Stored values stay the same (low/medium/high ...). Only the wording shown to people changed.
    // The numeric thresholds live in App\Services\RecommendationService.
    public const CUSHIONING = [
        'low' => 'Firm and responsive',
        'medium' => 'Balanced',
        'high' => 'Soft and plush',
    ];

    public const WEIGHT = [
        'light' => 'Lightweight',
        'medium' => 'Balanced',
        'heavy' => 'Sturdy and heavier',
    ];

    public const DROP = [
        'low' => 'Low drop',
        'medium' => 'Medium drop',
        'high' => 'High drop',
    ];

    public const CARBON = [
        'yes' => 'Prefer a carbon plate',
        'no' => 'Prefer no carbon plate',
    ];

    /** One-line explanations shown under each choice in the form. */
    public const HINTS = [
        'cushioning' => [
            'low' => 'Closer to the ground and snappier. Stack height under 38 mm.',
            'medium' => 'A middle ground. Stack height 38 to 41.9 mm.',
            'high' => 'A thick, cushioned ride, also the pick for maximum cushioning. Stack height 42 mm and up.',
        ],
        'weight_pref' => [
            'light' => 'Feels quick and nimble. Under 230 g.',
            'medium' => 'A middle ground. 230 to 279.9 g.',
            'heavy' => 'More structure, and often more cushioning. 280 g and up.',
        ],
        'drop_pref' => [
            'low' => 'Flatter, with the heel closer to the forefoot. 6 mm or less.',
            'medium' => 'A common all-rounder. Over 6 up to 8 mm.',
            'high' => 'More heel lift, like most everyday sneakers. Over 8 mm.',
        ],
        'carbon_pref' => [
            'yes' => 'A stiff plate inside the midsole, usually in race-day shoes.',
            'no' => 'A more traditional, flexible feel.',
        ],
    ];

    /** Short phrases used inside sentences ("the soft and plush cushioning you picked"). */
    public const PHRASES = [
        'cushioning' => ['low' => 'firm and responsive', 'medium' => 'balanced', 'high' => 'soft and plush'],
        'weight_pref' => ['light' => 'lightweight', 'medium' => 'mid-weight', 'heavy' => 'heavier'],
        'drop_pref' => ['low' => 'low heel drop', 'medium' => 'medium heel drop', 'high' => 'high heel drop'],
    ];

    protected $fillable = [
        'name', 'purpose', 'max_budget_idr', 'cushioning', 'weight_pref',
        'drop_pref', 'carbon_pref', 'brand_id',
    ];

    protected function casts(): array
    {
        return ['max_budget_idr' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class);
    }

    // ---- Form helpers ----

    /** @return array<string, array{0: string, 1: string}> value => [title, hint] */
    public static function choices(string $field): array
    {
        $labels = [
            'cushioning' => self::CUSHIONING,
            'weight_pref' => self::WEIGHT,
            'drop_pref' => self::DROP,
            'carbon_pref' => self::CARBON,
        ][$field];

        $out = [];
        foreach ($labels as $value => $label) {
            $out[$value] = [$label, self::HINTS[$field][$value]];
        }

        return $out;
    }

    /** @return array<string, array{0: string, 1: string}> category => [friendly name, blurb] */
    public static function purposeChoices(): array
    {
        $out = [];
        foreach (Shoe::CATEGORY_INFO as $category => $info) {
            $out[$category] = [$info['label'], $info['blurb']];
        }

        return $out;
    }

    // ---- Summaries ----

    /** Short, readable chips for a saved profile. */
    public function chips(): array
    {
        return self::chipsFromArray([
            'purpose' => $this->purpose,
            'max_budget_idr' => $this->max_budget_idr,
            'cushioning' => $this->cushioning,
            'weight_pref' => $this->weight_pref,
            'drop_pref' => $this->drop_pref,
            'carbon_pref' => $this->carbon_pref,
            'brand' => $this->brand?->name,
        ]);
    }

    /** Works for a live profile and for the snapshot stored with a recommendation. */
    public static function chipsFromArray(array $p): array
    {
        $chips = [];

        if (! empty($p['purpose'])) {
            $chips[] = Shoe::categoryLabel($p['purpose']);
        }
        if (! empty($p['max_budget_idr'])) {
            $chips[] = 'Up to ' . Shoe::formatPrice((int) $p['max_budget_idr']);
        }
        if (! empty($p['cushioning'])) {
            $chips[] = self::CUSHIONING[$p['cushioning']] ?? $p['cushioning'];
        }
        if (! empty($p['weight_pref'])) {
            $chips[] = self::WEIGHT[$p['weight_pref']] ?? $p['weight_pref'];
        }
        if (! empty($p['drop_pref'])) {
            $chips[] = self::DROP[$p['drop_pref']] ?? $p['drop_pref'];
        }
        if (! empty($p['carbon_pref'])) {
            $chips[] = $p['carbon_pref'] === 'yes' ? 'Carbon plate' : 'No carbon plate';
        }
        if (! empty($p['brand'])) {
            $chips[] = $p['brand'];
        }

        return $chips;
    }
}
