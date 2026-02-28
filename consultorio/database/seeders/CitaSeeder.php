<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\Medico;
use App\Models\Cliente;
use App\Models\Estatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Genera 10 registros de prueba para la tabla citas.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('es_MX');

        // Precargar IDs de tablas relacionadas
        $medicoIds = Medico::pluck('id')->toArray();
        $clienteIds = Cliente::pluck('id')->toArray();
        $estatusIds = Estatus::pluck('id')->toArray();

        for ($i = 0; $i < 10; $i++) {
            Cita::create([
                'fecha_reservacion' => $faker->optional()->randomElement([$faker->date('Y-m-d'), null]) ?? $faker->date('Y-m-d'),
                'fecha_creacion' => $faker->optional()->randomElement([$faker->date('Y-m-d'), null]) ?? $faker->date('Y-m-d'),
                'medicos_id' => !empty($medicoIds) ? $faker->randomElement($medicoIds) : 1,
                'clientes_id' => !empty($clienteIds) ? $faker->randomElement($clienteIds) : 1,
                'estatus_id' => !empty($estatusIds) ? $faker->randomElement($estatusIds) : 1,
            ]);
        }
    }
}
