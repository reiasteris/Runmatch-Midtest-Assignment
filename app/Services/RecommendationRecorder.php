<?php

namespace App\Services;

use App\Models\Preference;
use App\Models\Recommendation;
use Illuminate\Support\Facades\DB;

/**
 * Runs the recommendation engine for a saved preference and stores the result as history.
 * (This is the persistence code that used to live inside RecommendationController::store;
 * the scoring itself still happens in RecommendationService, unchanged.)
 */
class RecommendationRecorder
{
    public function __construct(private RecommendationService $service)
    {
    }

    public function record(Preference $preference): Recommendation
    {
        $result = $this->service->generate($preference);

        return DB::transaction(function () use ($preference, $result) {
            $recommendation = Recommendation::create([
                'user_id' => $preference->user_id,
                'preference_id' => $preference->id,
                'preference_snapshot' => [
                    'name' => $preference->name,
                    'purpose' => $preference->purpose,
                    'max_budget_idr' => $preference->max_budget_idr,
                    'cushioning' => $preference->cushioning,
                    'weight_pref' => $preference->weight_pref,
                    'drop_pref' => $preference->drop_pref,
                    'carbon_pref' => $preference->carbon_pref,
                    'brand' => $preference->brand?->name,
                ],
                'result_count' => count($result['items']),
                'generated_at' => now(),
            ]);

            foreach ($result['items'] as $index => $row) {
                $recommendation->items()->create([
                    'shoe_id' => $row['shoe']->id,
                    'ranking' => $index + 1,
                    'matching_score' => $row['matching_score'],
                    'shoe_snapshot' => $row['snapshot'],
                    'score_breakdown' => $row['breakdown'],
                ]);
            }

            return $recommendation;
        });
    }
}
