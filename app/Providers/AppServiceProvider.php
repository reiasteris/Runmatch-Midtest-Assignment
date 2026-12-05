<?php

namespace App\Providers;

use App\Models\Preference;
use App\Models\Recommendation;
use App\Policies\PreferencePolicy;
use App\Policies\RecommendationPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination links styled for Bootstrap 5 (the default is Tailwind).
        Paginator::useBootstrapFive();

        Gate::policy(Preference::class, PreferencePolicy::class);
        Gate::policy(Recommendation::class, RecommendationPolicy::class);
    }
}
