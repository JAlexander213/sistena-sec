<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nombre' => 'Admin',
            'apellido' => 'Sistema',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'), // Cambia esto por una contraseña segura
            'rol' => 'admin',
            'status' => true,
        ]);
    }
}
