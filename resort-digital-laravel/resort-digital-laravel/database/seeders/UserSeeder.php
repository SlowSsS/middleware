<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Crea los usuarios de prueba del Resort Digital.
     */
    public function run(): void
    {
        // 1. Administrador mayor de edad
        User::updateOrCreate(
            ['email' => 'admin@resort.test'],
            [
                'name' => 'Director del Resort',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'age' => 35,
            ]
        );

        // 2. Usuario normal mayor de edad
        User::updateOrCreate(
            ['email' => 'adulto@resort.test'],
            [
                'name' => 'Cliente Adulto',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'age' => 25,
            ]
        );

        // 3. Usuario normal menor de edad
        User::updateOrCreate(
            ['email' => 'menor@resort.test'],
            [
                'name' => 'Cliente Menor',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'age' => 16,
            ]
        );
    }
}
