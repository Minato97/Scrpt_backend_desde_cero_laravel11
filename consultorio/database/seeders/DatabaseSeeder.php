<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Orden: tablas base → tablas con dependencias (respeta FK order).
     */
    public function run(): void
    {
        $this->call(RolSeeder::class);
        $this->call(EstatusSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(ClienteSeeder::class);
        $this->call(ServicioSeeder::class);
        $this->call(MedicoSeeder::class);
        $this->call(CitaSeeder::class);
        $this->call(ServiciosCitaSeeder::class);
        $this->call(HorarioSeeder::class);
        $this->call(MedicosHorarioSeeder::class);
    }
}
