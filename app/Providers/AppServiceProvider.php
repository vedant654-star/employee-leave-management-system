<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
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
        Schema::defaultStringLength(191);

       Gate::define('is-admin', function ($user) {
            return $user->role_id == 2;
        });

        Gate::define('is-manager', function ($user) {
            return $user->role_id == 4;
        });

        Gate::define('is-employee', function ($user) {
            return $user->role_id == 6;
        });
    }
}
