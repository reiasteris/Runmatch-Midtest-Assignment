<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('dashboard', [
            'firstName' => Str::before($user->name, ' '),
            'preferences' => $user->preferences()->with('brand')->latest()->take(4)->get(),
            'recommendations' => $user->recommendations()
                ->with(['items' => fn ($q) => $q->where('ranking', 1)])
                ->latest('generated_at')->take(4)->get(),
            'preferenceCount' => $user->preferences()->count(),
            'recommendationCount' => $user->recommendations()->count(),
            'featuredShoes' => Shoe::with('brand')->whereNotNull('score')
                ->orderByDesc('score')->orderBy('model')->take(4)->get(),
        ]);
    }
}
