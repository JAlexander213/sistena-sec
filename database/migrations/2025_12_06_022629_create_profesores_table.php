<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfesoresTable extends Migration
{
    public function up()
    {
        Schema::create('profesores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('especialidad')->nullable();
            $table->timestamps();

            $table->unique(['user_id']); // un user sólo puede ser profesor una vez
        });
    }

    public function down()
    {
        Schema::dropIfExists('profesores');
    }
}
