<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            GruposSeeder::class,
            ProfesoresSeeder::class,
            AlumnosSeeder::class,
            TutoresSeeder::class,
            MateriasSeeder::class,
            GrupoProfesorSeeder::class,
            CalificacionesSeeder::class,
        ]);
    }
}
