<?php

namespace Database\Factories;

use App\Models\Equipamento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class IndisponibilidadeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "data_inicio"=>fake()->date(),
            "data_fim"=>fake()->date(),
            "motivo"=>fake()->text(),
            'id_equipamento' => Equipamento::factory(),
        ];
    }
}
