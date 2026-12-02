<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Model>
 */
class UtilizadorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' =>fake()->name(),
            'email'=> fake()->unique()->safeEmail(),
            "palavra_passe"=>Hash::make("password"),
            "telefone"=>fake()->phoneNumber(),
            'role' => fake()->randomElement(['Utilizador', 'Gestor', 'Administrador']),
            'remember_token' => Str::random(10),
            'current_team_id' => null,
            'profile_photo_path' => null,


        ];
    }
}
