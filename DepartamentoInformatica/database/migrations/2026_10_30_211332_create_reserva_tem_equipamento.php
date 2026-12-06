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
        Schema::create('reserva_tem_equipamento', function (Blueprint $table) {
            $table->foreignId('id_reserva')
                ->constrained('reservas','id_reserva')
                ->cascadeOnDelete();;
            $table->foreignId('id_equipamento')
                ->constrained('equipamentos','id_equipamento')
                ->cascadeOnDelete();;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserva_has_equipamento');
    }
};
