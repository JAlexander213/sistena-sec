<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlumnoGrupoTable extends Migration
{
    public function up()
    {
        Schema::create('alumno_grupo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->onDelete('cascade'); // si se borra el alumno, se borra la asignación
            $table->foreignId('grupo_id')->constrained('grupos')->onDelete('cascade'); // si se borra el grupo, se borra la asignación
            $table->timestamps();

            $table->unique(['alumno_id', 'grupo_id']); // evita asignaciones duplicadas
        });
    }

    public function down()
    {
        Schema::dropIfExists('alumno_grupo');
    }
}
