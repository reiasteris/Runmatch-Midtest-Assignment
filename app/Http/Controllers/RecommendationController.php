<?php

namespace App\Http\Controllers;

use App\Models\Preference;
use App\Models\Recommendation;
use App\Services\RecommendationRecorder;
use App\Support\MatchExplainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RecommendationController extends Controller
{
    public function index()
    {
        $recommendations = auth()->user()->recommendations()
            // only the #1 shoe of each session is needed for the list
            ->with(['items' => fn ($q) => $q->where('ranking', 1)])
            ->latest('generated_at')
            ->paginate(10);

        return view('recommendations.index', compact('recommendations'));
    }

    /** Generate recommendations from a saved preference and store them as history. */
    public function store(Preference $preference, RecommendationRecorder $recorder)
    {
        Gate::authorize('view', $preference);

        $recommendation = $recorder->record($preference);

        return redirect()->route('recommendations.show', $recommendation)
            ->with('success', "Fresh matches for \"{$preference->name}\" are ready.");
    }

    public function show(Request $request, Recommendation $recommendation)
    {
        Gate::authorize('view', $recommendation);

        $recommendation->load('items.shoe');

        $pref = $recommendation->preference_snapshot ?? [];
        $all = $recommendation->items->map(fn ($item) => MatchExplainer::card($item, $pref));

        // ---- Filters and sorting (presentation only; ranking and scores are untouched) ----
        $brands = $all->pluck('brand')->unique()->sort()->values();
        $categories = $all->pluck('category')->unique()->sort()->values();

        $brand = $this->choice($request->query('brand'), $brands->all());
        $category = $this->choice($request->query('category'), $categories->all());
        $sort = $this->choice($request->query('sort'), ['match', 'price_asc', 'price_desc']) ?? 'match';

        $cards = $all
            ->when($brand, fn ($c) => $c->where('brand', $brand))
            ->when($category, fn ($c) => $c->where('category', $category));

        $cards = match ($sort) {
            'price_asc' => $cards->sortBy(fn ($c) => $c['price'] ?? PHP_INT_MAX),
            'price_desc' => $cards->sortByDesc(fn ($c) => $c['price'] ?? -1),
            default => $cards->sortBy('rank'),
        };

        return view('recommendations.show', [
            'recommendation' => $recommendation,
            'pref' => $pref,
            'chips' => Preference::chipsFromArray($pref),
            'cards' => $cards->values(),
            'totalCount' => $all->count(),
            'brands' => $brands,
            'categories' => $categories,
            'filters' => ['brand' => $brand, 'category' => $category, 'sort' => $sort],
            'canEdit' => $recommendation->preference_id !== null,
        ]);
    }

    public function destroy(Recommendation $recommendation)
    {
        Gate::authorize('delete', $recommendation);

        $recommendation->delete();

        return redirect()->route('recommendations.index')->with('success', 'Removed from your history.');
    }

    /** Returns the value only if it is one of the allowed strings, otherwise null. */
    private function choice(mixed $value, array $allowed): ?string
    {
        return is_string($value) && in_array($value, $allowed, true) ? $value : null;
    }
}
