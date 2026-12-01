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
            $table->date('date_inicio');
            $table->date('data_fim');
            $table->tinyInteger('aprovado')->default(0);
            $table->foreignId('user_id')->constrained('users', 'id_utilizador');
            $table->foreignId('id_emprestimo')->constrained('emprestimos', 'id_emprestimo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserva');
    }
};
