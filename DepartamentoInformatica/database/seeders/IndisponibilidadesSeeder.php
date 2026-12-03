<?php

namespace Database\Seeders;

use App\Models\Equipamento;
use App\Models\Indisponibilidade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IndisponibilidadesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $equipamento = Equipamento::all();

        Indisponibilidade::factory(10)
            ->recycle($equipamento)
            ->create();

    }
}
