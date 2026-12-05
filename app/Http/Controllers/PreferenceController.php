<?php

namespace App\Http\Controllers;

use App\Http\Requests\PreferenceRequest;
use App\Models\Brand;
use App\Models\Preference;
use App\Services\RecommendationRecorder;
use Illuminate\Support\Facades\Gate;

class PreferenceController extends Controller
{
    public function index()
    {
        $preferences = auth()->user()->preferences()->with('brand')->latest()->paginate(9);

        return view('preferences.index', compact('preferences'));
    }

    public function create()
    {
        return view('preferences.create', [
            'preference' => new Preference(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function store(PreferenceRequest $request, RecommendationRecorder $recorder)
    {
        $preference = $request->user()->preferences()->create($request->validated());

        return $this->afterSave($request, $preference, $recorder, 'Profile saved. Hit "Get recommendations" whenever you are ready.');
    }

    public function edit(Preference $preference)
    {
        Gate::authorize('update', $preference);

        return view('preferences.edit', [
            'preference' => $preference,
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function update(PreferenceRequest $request, Preference $preference, RecommendationRecorder $recorder)
    {
        Gate::authorize('update', $preference);

        $preference->update($request->validated());

        return $this->afterSave($request, $preference, $recorder, 'Profile updated.');
    }

    public function destroy(Preference $preference)
    {
        Gate::authorize('delete', $preference);

        $preference->delete();   // past recommendations keep their own snapshot

        return redirect()->route('preferences.index')
            ->with('success', 'Profile deleted. Your past results are still in History.');
    }

    /** "Save & see matches" goes straight to results; plain "Save" returns to the profile list. */
    private function afterSave(PreferenceRequest $request, Preference $preference, RecommendationRecorder $recorder, string $message)
    {
        if ($request->input('after') === 'recommend') {
            $recommendation = $recorder->record($preference);

            return redirect()->route('recommendations.show', $recommendation)
                ->with('success', "Saved, and here are your matches for \"{$preference->name}\".");
        }

        return redirect()->route('preferences.index')->with('success', $message);
    }
}
