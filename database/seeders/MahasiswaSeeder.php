<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $aldi = User::where('email', 'aldi@stmikbandung.ac.id')->first();

        Mahasiswa::create([
            'user_id' => $aldi->id,
            'nim' => '1224020',
            'nama' => 'Aldi Mahasiswa',
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2024,
        ]);

        $yudha = User::where('email', 'yudha@stmikbandung.ac.id')->first();

        Mahasiswa::create([
            'user_id' => $yudha->id,
            'nim' => '1224017',
            'nama' => 'Yudha Mahasiswa',
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2024,
        ]);

        $cepi = User::where('email', 'cepi@stmikbandung.ac.id')->first();

        Mahasiswa::create([
            'user_id' => $cepi->id,
            'nim' => '1224023',
            'nama' => 'Cepi beat',
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2024,
        ]);
    }
}
