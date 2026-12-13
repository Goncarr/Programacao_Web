<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        // Gestor e Administrador
        Gate::define('gerir-equipamentos', function (User $user) {
            return $user->role === 'Gestor' || $user->role === 'Administrador';
        });

        // Só Administrador
        Gate::define('administrar', function (User $user) {
            return $user->role === 'Administrador';
        });
    }
}
