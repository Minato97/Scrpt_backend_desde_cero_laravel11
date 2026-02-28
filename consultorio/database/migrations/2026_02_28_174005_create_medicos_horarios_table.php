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
        Schema::create('medicos_horarios', function (Blueprint $table) {
            $table->string('consultorio', 45)->nullable();
            $table->foreignId('horarios_id')->constrained('horarios');
            $table->foreignId('medicos_id')->constrained('medicos');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicos_horarios');
    }
};
