<?php

namespace Database\Seeders;

use App\Models\KategoriSurat;
use Illuminate\Database\Seeder;

class KategoriSuratSeeder extends Seeder
{
    public function run(): void
    {
        KategoriSurat::create([
            'nama' => 'Surat Keterangan Mahasiswa',
            'deskripsi' => 'Surat yang menerangkan bahwa mahasiswa terdaftar sebagai mahasiswa aktif.',
            'status' => 'aktif',
        ]);

        KategoriSurat::create([
            'nama' => 'Surat Pengantar Penelitian',
            'deskripsi' => 'Surat pengantar mahasiswa untuk melakukan penelitian pada instansi tertentu.',
            'status' => 'aktif',
        ]);

        KategoriSurat::create([
            'nama' => 'Surat Pengantar Magang',
            'deskripsi' => 'Surat pengantar mahasiswa untuk melaksanakan Magang.',
            'status' => 'aktif',
        ]);

        KategoriSurat::create([
            'nama' => 'Surat Lainnya',
            'deskripsi' => 'Pengajuan surat dengan jenis yang tidak tercantum pada daftar.',
            'status' => 'aktif',
        ]);
    }
}