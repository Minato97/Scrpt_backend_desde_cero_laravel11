<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Agrega columnas del Workbench que no trae la migración base de Laravel.
     * IMPORTANTE: debe ejecutarse DESPUÉS de las migraciones de roles y estatus.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('apellido_paterno', 45)->nullable();
            $table->string('apellido_materno', 45)->nullable();
            $table->string('foto', 45)->nullable();
            $table->foreignId('roles_id')->constrained('roles');
            $table->foreignId('estatus_id')->constrained('estatus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['roles_id']);
            $table->dropForeign(['estatus_id']);
            $table->dropColumn('estatus_id');
            $table->dropColumn('roles_id');
            $table->dropColumn('apellido_paterno');
            $table->dropColumn('apellido_materno');
            $table->dropColumn('foto');
        });
    }
};
