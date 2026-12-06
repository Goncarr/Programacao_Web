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
        Schema::create('indisponibilidades', function (Blueprint $table) {
            $table->id('id_indisponibilidade');
            $table->date('data_inicio');
            $table->date('data_fim');
            $table->string('motivo');
            $table->foreignId('id_equipamento')
                ->constrained('equipamentos', 'id_equipamento')
                ->cascadeOnDelete();;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indisponibilidade');
    }
};
