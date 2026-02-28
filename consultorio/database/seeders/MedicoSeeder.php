<?php

namespace Database\Seeders;

use App\Models\Medico;
use App\Models\Estatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Genera 10 registros de prueba para la tabla medicos.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('es_MX');

        // Precargar IDs de tablas relacionadas
        $estatusIds = Estatus::pluck('id')->toArray();

        for ($i = 0; $i < 10; $i++) {
            Medico::create([
                'nombres' => $faker->optional()->randomElement([$faker->firstName(), null]) ?? $faker->firstName(),
                'apellido_paterno' => $faker->optional()->randomElement([$faker->lastName(), null]) ?? $faker->lastName(),
                'apellido_materno' => $faker->optional()->randomElement([$faker->lastName(), null]) ?? $faker->lastName(),
                'especialidad' => $faker->optional()->randomElement([$faker->jobTitle(), null]) ?? $faker->jobTitle(),
                'edad' => $faker->optional()->randomElement([$faker->numberBetween(1, 99), null]) ?? $faker->numberBetween(1, 99),
                'email' => $faker->optional()->randomElement([$faker->unique()->safeEmail(), null]) ?? $faker->unique()->safeEmail(),
                'telefono' => $faker->optional()->randomElement([$faker->phoneNumber(), null]) ?? $faker->phoneNumber(),
                'estatus_id' => !empty($estatusIds) ? $faker->randomElement($estatusIds) : 1,
            ]);
        }
    }
}
