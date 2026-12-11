<?php

namespace Database\Seeders;
use App\Models\Reserva;
use App\Models\User;
use App\Models\Equipamento;
use Illuminate\Database\Seeder;

class ReservasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $equipamentos = Equipamento::all();

        Reserva::factory(15)
            ->recycle($users)
            ->create()
            ->each(function ($reserva) use ($equipamentos) {
                $reserva->equipamentos()->attach(
                    $equipamentos->random(rand(1,4))->pluck('id_equipamento')->toArray()
                );
            });
    }
}
