<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        Gate::define('hasRole', function ($user, array $roles) {
            return in_array($user->role, $roles, true);
        });

        Gate::define('admin-only', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('operator-only', function ($user) {
            return $user->role === 'operator';
        });

        Gate::define('kepala-desa-only', function ($user) {
            return $user->role === 'kepala_desa';
        });
    }
}