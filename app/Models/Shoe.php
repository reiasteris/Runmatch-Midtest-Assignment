<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shoe extends Model
{
    public const CATEGORIES = [
        'Racing', 'Speed Trainer', 'Daily Trainer', 'Max Cushion', 'Stability', 'Trail',
    ];

    /**
     * Display-only helpers: a friendly name, a one-line blurb and an accent tone per category.
     * The stored category value (the array key) never changes.
     */
    public const CATEGORY_INFO = [
        'Daily Trainer' => ['label' => 'Daily training', 'blurb' => 'Your everyday shoe for easy and steady runs.', 'tone' => 'neutral'],
        'Speed Trainer' => ['label' => 'Speed training', 'blurb' => 'Lighter and snappier, for tempo runs and intervals.', 'tone' => 'blue'],
        'Racing' => ['label' => 'Racing', 'blurb' => 'Made for race day: light, fast and usually pricier.', 'tone' => 'orange'],
        'Max Cushion' => ['label' => 'Max cushion / recovery', 'blurb' => 'Extra soft landings for long runs and recovery days.', 'tone' => 'neutral'],
        'Stability' => ['label' => 'Stability', 'blurb' => 'Extra support to keep your stride steady.', 'tone' => 'neutral'],
        'Trail' => ['label' => 'Trail', 'blurb' => 'Grippy shoes for dirt, rocks and uneven ground.', 'tone' => 'neutral'],
    ];

    protected $fillable = [
        'brand_id', 'model', 'release_date', 'release_region', 'category',
        'weight_g', 'heel_drop_mm', 'stack_height_mm', 'has_carbon_plate',
        'midsole', 'outsole', 'score', 'msrp_idr',
        'image_url', 'product_url', 'official_url', 'description',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'weight_g' => 'float',
            'heel_drop_mm' => 'float',
            'stack_height_mm' => 'float',
            'has_carbon_plate' => 'boolean',
            'score' => 'integer',
            'msrp_idr' => 'integer',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function recommendationItems(): HasMany
    {
        return $this->hasMany(RecommendationItem::class);
    }

    // ---- Price ----

    public function priceLabel(): string
    {
        return self::formatPrice($this->msrp_idr);
    }

    public static function formatPrice(?int $value): string
    {
        return $value === null ? '-' : 'Rp' . number_format($value, 0, ',', '.');
    }

    // ---- Category helpers ----

    public static function categoryLabel(?string $category): string
    {
        return self::CATEGORY_INFO[$category]['label'] ?? (string) $category;
    }

    public static function categoryTone(?string $category): string
    {
        return self::CATEGORY_INFO[$category]['tone'] ?? 'neutral';
    }

    // ---- Links (only plain http/https URLs are ever rendered) ----

    public function imageSrc(): ?string
    {
        return self::httpUrl($this->image_url);
    }

    public function productLink(): ?string
    {
        return self::httpUrl($this->product_url);
    }

    public function officialLink(): ?string
    {
        return self::httpUrl($this->official_url);
    }

    private static function httpUrl(?string $url): ?string
    {
        $url = trim((string) $url);

        if ($url === '' || ! preg_match('#^https?://#i', $url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        return $url;
    }

    // ---- Presentation helpers ----

    /** 198.0 -> "198", 6.5 -> "6.5" */
    public static function num(float|int|null $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return rtrim(rtrim(number_format((float) $value, 1, '.', ''), '0'), '.');
    }

    /**
     * Specs with a plain-language explanation, used on the detail page.
     * A null value means "not listed" and is shown as such, never guessed.
     *
     * @return array<int, array{label: string, value: ?string, hint: string}>
     */
    public function specList(): array
    {
        return [
            [
                'label' => 'Weight',
                'value' => $this->weight_g !== null ? self::num($this->weight_g) . ' g' : null,
                'hint' => 'How heavy the shoe is. Lighter shoes feel quicker; heavier ones often carry more cushioning.',
            ],
            [
                'label' => 'Heel drop',
                'value' => $this->heel_drop_mm !== null ? self::num($this->heel_drop_mm) . ' mm' : null,
                'hint' => 'The height difference between the heel and the forefoot. A lower drop feels flatter; a higher drop lifts the heel more.',
            ],
            [
                'label' => 'Stack height',
                'value' => $this->stack_height_mm !== null ? self::num($this->stack_height_mm) . ' mm' : null,
                'hint' => 'How much material sits between your foot and the ground. It is one clue to cushioning, not the whole story.',
            ],
            [
                'label' => 'Carbon plate',
                'value' => $this->has_carbon_plate ? 'Yes' : 'No',
                'hint' => 'A thin, stiff plate inside the midsole, mostly found in race-day shoes. It changes how the shoe rides, and not everyone likes the feel.',
            ],
            [
                'label' => 'Midsole',
                'value' => $this->midsole,
                'hint' => 'The foam layer that cushions every step.',
            ],
            [
                'label' => 'Outsole',
                'value' => $this->outsole,
                'hint' => 'The rubber on the bottom that grips the ground.',
            ],
            [
                'label' => 'Overall score',
                'value' => $this->score !== null ? $this->score . ' / 100' : null,
                'hint' => 'A general rating that came with the shoe data. It counts a little toward your match score.',
            ],
        ];
    }
}
