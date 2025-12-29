<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMateriasTable extends Migration
{
    public function up()
    {
        Schema::create('materias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->tinyInteger('grado')->unsigned(); // 1,2,3
            $table->timestamps();

            $table->unique(['nombre', 'grado']); // evita duplicados por grado
        });
    }

    public function down()
    {
        Schema::dropIfExists('materias');
    }
}
