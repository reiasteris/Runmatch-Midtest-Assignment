<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recommendation extends Model
{
    protected $fillable = ['user_id', 'preference_id', 'preference_snapshot', 'result_count', 'generated_at'];

    protected function casts(): array
    {
        return [
            'preference_snapshot' => 'array',
            'generated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function preference(): BelongsTo
    {
        return $this->belongsTo(Preference::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RecommendationItem::class)->orderBy('ranking');
    }
}
