<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class EmprestimoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $data_levantamento = fake()->dateTimeBetween('-1 month', '+1 month');
        $data_devolucao = fake()->dateTimeBetween($data_levantamento, (clone $data_levantamento)->modify('+15 days'));
        return [
            "data_levantamento"=>$data_levantamento->format("d-m-y"),
            "data_devolucao"=>$data_devolucao->format("d-m-y"),
        ];
    }
}
