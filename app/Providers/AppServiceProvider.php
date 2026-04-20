<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Models\PointsLog::observe(\App\Observers\PointsLogObserver::class);

        view()->composer('layouts.app', function ($view) {
            if (auth()->check() && auth()->user()->role === 'admin') {
                $pendingLeaves = \App\Models\LeaveRequest::where('status', 'pending')->count();
                $view->with('pendingLeavesCount', $pendingLeaves);
            }
        });
    }
}
