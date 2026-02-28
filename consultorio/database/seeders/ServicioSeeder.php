<?php

namespace Database\Seeders;

use App\Models\Servicio;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Genera 10 registros de prueba para la tabla servicios.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('es_MX');

        // Precargar IDs de tablas relacionadas
        // Sin dependencias de FK

        for ($i = 0; $i < 10; $i++) {
            Servicio::create([
                'servicio' => $faker->optional()->randomElement([$faker->words(2, true), null]) ?? $faker->words(2, true),
                'costo' => $faker->optional()->randomElement([$faker->randomFloat(2, 10, 9999), null]) ?? $faker->randomFloat(2, 10, 9999),
                'duracion' => $faker->optional()->randomElement([$faker->numberBetween(15, 120), null]) ?? $faker->numberBetween(15, 120),
                'descripcion' => $faker->optional()->randomElement([$faker->sentence(12), null]) ?? $faker->sentence(12),
                'servicioscol' => $faker->optional()->randomElement([$faker->words(2, true), null]) ?? $faker->words(2, true),
            ]);
        }
    }
}
