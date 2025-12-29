<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grupo;

class GruposSeeder extends Seeder
{
    public function run(): void
    {
        $grupos = [
            ['nombre' => 'A', 'grado' => 1],
            ['nombre' => 'B', 'grado' => 1],
            ['nombre' => 'A', 'grado' => 2],
            ['nombre' => 'B', 'grado' => 2],
            ['nombre' => 'A', 'grado' => 3],
            ['nombre' => 'B', 'grado' => 3],
        ];

        foreach ($grupos as $grupo) {
            Grupo::create($grupo);
        }
    }
}