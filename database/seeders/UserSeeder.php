<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@stmikbandung.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Aldi Mahasiswa',
            'email' => 'aldi@stmikbandung.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        User::create([
            'name' => 'Yudha Mahasiswa',
            'email' => 'yudha@stmikbandung.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        User::create([
            'name' => 'Cepi Beat',
            'email' => 'cepi@stmikbandung.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

    }
}
