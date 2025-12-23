<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario ADMIN
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'ADMIN',
        ]);

        // Crear usuarios DT
        User::create([
            'name' => 'DT 1',
            'email' => 'dt1@example.com',
            'password' => Hash::make('password'),
            'role' => 'DT',
        ]);

        User::create([
            'name' => 'DT 2',
            'email' => 'dt2@example.com',
            'password' => Hash::make('password'),
            'role' => 'DT',
        ]);
    }
}

