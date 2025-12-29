<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nombre')->after('id');
            $table->string('apellido')->after('nombre');
            // Usamos unsignedSmallInteger para año (1900..21535 suficiente)
            $table->unsignedSmallInteger('anio_nacimiento')->nullable()->after('apellido');
            $table->boolean('status')->default(true)->after('password'); // activo = true
            $table->enum('rol', ['admin', 'profesor', 'alumno', 'tutor'])->default('alumno')->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nombre', 'apellido', 'anio_nacimiento', 'status', 'rol']);
        });
    }
};
