<?php

namespace Database\Seeders;

use App\Models\Equipamento;
use App\Models\Categoria;
use Illuminate\Database\Seeder;

class EquipamentosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = Categoria::all();

        Equipamento::factory(10)
            ->recycle($categorias)
            ->create();
    }

}
