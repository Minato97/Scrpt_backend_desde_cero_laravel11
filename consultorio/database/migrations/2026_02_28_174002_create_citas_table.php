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
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_reservacion')->nullable();
            $table->dateTime('fecha_creacion')->nullable();
            $table->foreignId('medicos_id')->constrained('medicos');
            $table->foreignId('clientes_id')->constrained('clientes');
            $table->foreignId('estatus_id')->constrained('estatus');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
