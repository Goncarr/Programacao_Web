<?php

namespace Database\Seeders;
use App\Models\Emprestimo;
use Illuminate\Database\Seeder;

class EmprestimosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Emprestimo::factory(10)->create();
    }
}
