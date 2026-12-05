<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Shoe;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'shoeCount' => Shoe::count(),
            'brandCount' => Brand::count(),
            'categories' => Shoe::CATEGORY_INFO,
            'byCategory' => Shoe::select('category', DB::raw('count(*) as total'))
                ->groupBy('category')->pluck('total', 'category'),
            // The real base weights of the matching engine, shown so the "how it works" section is honest.
            'weights' => collect(RecommendationService::WEIGHTS)->except('score')
                ->map(fn ($weight, $key) => ['label' => RecommendationService::LABELS[$key], 'weight' => $weight])
                ->values(),
        ]);
    }
}
