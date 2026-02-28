<?php

namespace Database\Seeders;

use App\Models\Cliente;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Genera 10 registros de prueba para la tabla clientes.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('es_MX');

        // Precargar IDs de tablas relacionadas
        // Sin dependencias de FK

        for ($i = 0; $i < 10; $i++) {
            Cliente::create([
                'nombres' => $faker->optional()->randomElement([$faker->firstName(), null]) ?? $faker->firstName(),
                'apellido_paterno' => $faker->optional()->randomElement([$faker->lastName(), null]) ?? $faker->lastName(),
                'apellido_materno' => $faker->optional()->randomElement([$faker->lastName(), null]) ?? $faker->lastName(),
                'genero' => $faker->optional()->randomElement([$faker->randomElement(['masculino', 'femenino', 'otro']), null]) ?? $faker->randomElement(['masculino', 'femenino', 'otro']),
                'edad' => $faker->optional()->randomElement([$faker->numberBetween(1, 99), null]) ?? $faker->numberBetween(1, 99),
                'telefono' => $faker->optional()->randomElement([$faker->phoneNumber(), null]) ?? $faker->phoneNumber(),
                'email' => $faker->optional()->randomElement([$faker->unique()->safeEmail(), null]) ?? $faker->unique()->safeEmail(),
            ]);
        }
    }
}
