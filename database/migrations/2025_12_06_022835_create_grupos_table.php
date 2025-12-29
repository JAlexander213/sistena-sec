<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGruposTable extends Migration
{
    public function up()
    {
        Schema::create('grupos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // ej: "1-A" o "2-B"
            $table->tinyInteger('grado')->unsigned();
            $table->foreignId('profesor_id')->nullable()->constrained('profesores')->onDelete('set null'); // profesor responsable
            $table->timestamps();

            $table->unique(['nombre', 'grado']); // "1-A" sólo una vez por grado
        });
    }

    public function down()
    {
        Schema::dropIfExists('grupos');
    }
}
