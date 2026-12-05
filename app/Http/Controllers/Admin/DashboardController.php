<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Recommendation;
use App\Models\Shoe;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'shoeCount' => Shoe::count(),
            'brandCount' => Brand::count(),
            'userCount' => User::where('role', 'user')->count(),
            'recommendationCount' => Recommendation::count(),
            'missingImageCount' => Shoe::whereNull('image_url')->orWhere('image_url', '')->count(),
            'byCategory' => Shoe::select('category', DB::raw('count(*) as total'))
                ->groupBy('category')->orderByDesc('total')->pluck('total', 'category'),
            'latestShoes' => Shoe::with('brand')->latest()->take(5)->get(),
        ]);
    }
}
