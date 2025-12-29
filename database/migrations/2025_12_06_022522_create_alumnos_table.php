<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlumnosTable extends Migration
{
    public function up()
    {
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); //si se borra el usuario, se borra el alumno
            $table->tinyInteger('grado')->unsigned()->nullable(); // 1,2,3
            $table->string('grupo')->nullable(); // ejemplo: "A", "B"
            $table->timestamps();

            $table->unique(['user_id']); // un user sólo puede ser un alumno
        });
    }

    public function down()
    {
        Schema::dropIfExists('alumnos');
    }
}
