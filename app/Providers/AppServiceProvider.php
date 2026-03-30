<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Course;
use App\Observers\CourseObserver;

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
        // Set custom pagination view
        \Illuminate\Pagination\Paginator::defaultView('pagination.bootstrap-4-custom');
        
        // Register Course Observer
        Course::observe(CourseObserver::class);
    }
}
