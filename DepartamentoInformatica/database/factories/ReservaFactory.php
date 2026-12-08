<?php

namespace Database\Factories;

use App\Models\User;
use  App\Models\Emprestimo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class ReservaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $dataInicio = fake()->dateTimeBetween('-1 month', '+1 month');
        $dataFim = fake()->dateTimeBetween($dataInicio, (clone $dataInicio)->modify('+15 days'));
        return [
            'data_inicio' => $dataInicio->format('Y-m-d'),
            'data_fim' => $dataFim->format('Y-m-d'),
            'user_id' => User::factory(),
            'id_emprestimo' => Emprestimo::factory(),

        ];
    }
}
