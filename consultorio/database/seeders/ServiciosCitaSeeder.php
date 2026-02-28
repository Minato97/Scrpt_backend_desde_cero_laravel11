<?php

namespace Database\Seeders;

use App\Models\ServiciosCita;
use App\Models\Servicio;
use App\Models\Cita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiciosCitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Genera 10 registros de prueba para la tabla servicios_citas.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('es_MX');

        // Precargar IDs de tablas relacionadas
        $servicioIds = Servicio::pluck('id')->toArray();
        $citaIds = Cita::pluck('id')->toArray();

        for ($i = 0; $i < 10; $i++) {
            ServiciosCita::create([
                'servicios_id' => !empty($servicioIds) ? $faker->randomElement($servicioIds) : 1,
                'citas_id' => !empty($citaIds) ? $faker->randomElement($citaIds) : 1,
            ]);
        }
    }
}
