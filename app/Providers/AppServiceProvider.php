<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Admission;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // You can register any custom bindings or helpers here if needed later.
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /**
         * --------------------------------------------------------------
         * ✅ 1. Auto-share student admission data with layouts.student
         * --------------------------------------------------------------
         * This runs every time a Blade view that extends `layouts.student`
         * is rendered. It attaches `$admissions` automatically so you
         * don’t have to pass it from every controller.
         */
        if (function_exists('mb_internal_encoding')) {
        @mb_internal_encoding('UTF-8');
    }
    if (function_exists('mb_regex_encoding')) {
        @mb_regex_encoding('UTF-8');
    }
    
        View::composer('layouts.student', function ($view) {
            $user = Auth::user();
            $admissions = collect();

            if ($user) {
                $admissions = Admission::with('course')
                    ->where('user_id', $user->id)
                    ->get();
            }

            $view->with('admissions', $admissions);
        });

        /**
         * --------------------------------------------------------------
         * ✅ 2. Optional: share current user globally (for convenience)
         * --------------------------------------------------------------
         * Now `{{ $currentUser->name }}` works in any Blade view.
         */
        View::share('currentUser', Auth::user());
    }
}
