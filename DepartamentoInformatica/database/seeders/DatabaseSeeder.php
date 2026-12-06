<?php

namespace Database\Seeders;

use App\Models\Utilizadores;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UtilizadoresSeeder::class,
            CategoriasSeeder::class,
            EmprestimosSeeder::class,
            EquipamentosSeeder::class,
            ReservasSeeder::class,
            IndisponibilidadesSeeder::class,
        ]);
    }
}
