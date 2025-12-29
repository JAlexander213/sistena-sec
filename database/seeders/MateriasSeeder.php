<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Materia;

class MateriasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Materias para grado 1
        $materiasGrado1 = [
            'Español',
            'Matemáticas',
            'Artística',
            'Educación Física',
            'Geografía',
            'Historia',
            'Biología'
        ];

        foreach ($materiasGrado1 as $materia) {
            Materia::create(['nombre' => $materia, 'grado' => 1]);
        }

        // Materias para grado 2
        $materiasGrado2 = [
            'Español 2',
            'Matemáticas 2',
            'Artística 2',
            'Educación Física',
            'Computación',
            'Historia 2',
            'Física'
        ];

        foreach ($materiasGrado2 as $materia) {
            Materia::create(['nombre' => $materia, 'grado' => 2]);
        }

        // Materias para grado 3
        $materiasGrado3 = [
            'Lengua y Comunicación',
            'Matemáticas 3',
            'Artística 3',
            'Educación Física',
            'Tecnología',
            'Historia 3',
            'Química'
        ];

        foreach ($materiasGrado3 as $materia) {
            Materia::create(['nombre' => $materia, 'grado' => 3]);
        }
    }
}
