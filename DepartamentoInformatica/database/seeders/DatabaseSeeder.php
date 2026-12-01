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
        // Utilizadores::factory(10)->create();

        Utilizadores::factory()->create([
            'name' => 'Test Utilizadores',
            'email' => 'test@example.com',
        ]);
    }
}
