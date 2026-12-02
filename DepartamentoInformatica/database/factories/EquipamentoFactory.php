<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class EquipamentoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome' => fake()->words(2, true),
            'codigo' => fake()->unique()->bothify('EQ-####'),
            'descricao' => fake()->paragraph(),
            'estado' => fake()->randomElement(['Bom', 'Razoavél', 'Usado']),

            'localizacao' =>fake()->sentence(),
            'id_categoria' => Categoria::factory(),
        ];
    }
}
