<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id('id_reserva');
            $table->date('data_inicio');
            $table->date('data_fim');
            $table->foreignId('user_id')
                ->constrained('users', 'id_utilizador')
                ->cascadeOnDelete();
            $table->foreignId('id_emprestimo')
                ->unique()                                  // cada empréstimo só pode ter uma reserva
                ->constrained('emprestimos', 'id_emprestimo')
                ->cascadeOnDelete();
            $table->boolean('aprovado')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
