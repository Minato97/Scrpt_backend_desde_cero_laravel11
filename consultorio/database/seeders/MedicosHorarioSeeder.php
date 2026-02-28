<?php

namespace Database\Seeders;

use App\Models\MedicosHorario;
use App\Models\Horario;
use App\Models\Medico;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicosHorarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Genera 10 registros de prueba para la tabla medicos_horarios.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('es_MX');

        // Precargar IDs de tablas relacionadas
        $horarioIds = Horario::pluck('id')->toArray();
        $medicoIds = Medico::pluck('id')->toArray();

        for ($i = 0; $i < 10; $i++) {
            MedicosHorario::create([
                'consultorio' => $faker->optional()->randomElement([$faker->words(2, true), null]) ?? $faker->words(2, true),
                'horarios_id' => !empty($horarioIds) ? $faker->randomElement($horarioIds) : 1,
                'medicos_id' => !empty($medicoIds) ? $faker->randomElement($medicoIds) : 1,
            ]);
        }
    }
}
