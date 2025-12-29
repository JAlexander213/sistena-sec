<?php
require_once 'vendor/autoload.php';

use App\Models\Materia;
// Listar todas las materias por grado
$materias1 = Materia::where('grado', 1)->pluck('nombre');
echo 'Grado 1: ' . $materias1->join(', ') . PHP_EOL;

$materias2 = Materia::where('grado', 2)->pluck('nombre');
echo 'Grado 2: ' . $materias2->join(', ') . PHP_EOL;

$materias3 = Materia::where('grado', 3)->pluck('nombre');
echo 'Grado 3: ' . $materias3->join(', ') . PHP_EOL;
?>