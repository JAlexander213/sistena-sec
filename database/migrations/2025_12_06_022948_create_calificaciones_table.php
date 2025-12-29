<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCalificacionesTable extends Migration
{
    public function up()
    {   
        //constrained sirve para crear la llave foranea
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->onDelete('cascade'); // si se borra el alumno, se borra la calificación
            $table->foreignId('materia_id')->constrained('materias')->onDelete('cascade'); // si se borra la materia, se borra la calificación
            $table->foreignId('grupo_id')->constrained('grupos')->onDelete('cascade'); // si se borra el grupo, se borra la calificación
            $table->tinyInteger('trimestre')->unsigned(); // 1,2,3
            $table->decimal('calificacion', 5, 2); // ej: 95.50
            $table->timestamps();

            // Evitar duplicados por alumno+materia+grupo+trimestre
            $table->unique(['alumno_id', 'materia_id', 'grupo_id', 'trimestre']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('calificaciones');
    }
}
