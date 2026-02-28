<?php

namespace Database\Seeders;

use App\Models\Horario;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HorarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Genera 10 registros de prueba para la tabla horarios.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('es_MX');

        // Precargar IDs de tablas relacionadas
        // Sin dependencias de FK

        for ($i = 0; $i < 10; $i++) {
            Horario::create([
                'dia' => $faker->optional()->randomElement([$faker->words(2, true), null]) ?? $faker->words(2, true),
                'hora_entrada' => $faker->optional()->randomElement([$faker->time('H:i:s'), null]) ?? $faker->time('H:i:s'),
                'hora_salida' => $faker->optional()->randomElement([$faker->time('H:i:s'), null]) ?? $faker->time('H:i:s'),
                'hora_inicio_receso' => $faker->optional()->randomElement([$faker->time('H:i:s'), null]) ?? $faker->time('H:i:s'),
                'hora_fin_receso' => $faker->optional()->randomElement([$faker->time('H:i:s'), null]) ?? $faker->time('H:i:s'),
            ]);
        }
    }
}
