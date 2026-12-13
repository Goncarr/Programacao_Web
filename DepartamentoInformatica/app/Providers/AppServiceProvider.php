<?php

namespace App\Providers;

use App\Models\Reserva;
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

        // Reservas: Gestor/Administrador podem gerir todas; o utilizador normal só as suas
        Gate::define('gerir-reserva', function (User $user, Reserva $reserva) {
            return in_array($user->role, ['Gestor', 'Administrador'])
                || $reserva->user_id === $user->id_utilizador;
        });
    }
}
