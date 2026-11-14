<?php

namespace App\Providers;

use App\Models\Analysis;
use App\Policies\V1\AnalysisPolicy;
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
        Gate::policy(Analysis::class, AnalysisPolicy::class);
    }
}
