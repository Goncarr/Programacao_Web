<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UtilizadoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Contas fixas (password: "password") para testar a aplicação e a API (Postman)
        User::factory()->create(['name' => 'Administrador', 'email' => 'admin@exemplo.pt',      'role' => 'Administrador']);
        User::factory()->create(['name' => 'Gestor',        'email' => 'gestor@exemplo.pt',     'role' => 'Gestor']);
        User::factory()->create(['name' => 'Utilizador',    'email' => 'utilizador@exemplo.pt', 'role' => 'Utilizador']);

        User::factory(10)->create();
    }
}
