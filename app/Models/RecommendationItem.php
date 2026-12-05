<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendationItem extends Model
{
    protected $fillable = ['recommendation_id', 'shoe_id', 'ranking', 'matching_score', 'shoe_snapshot', 'score_breakdown'];

    protected function casts(): array
    {
        return [
            'matching_score' => 'float',
            'shoe_snapshot' => 'array',
            'score_breakdown' => 'array',
        ];
    }

    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(Recommendation::class);
    }

    public function shoe(): BelongsTo
    {
        return $this->belongsTo(Shoe::class);
    }
}
