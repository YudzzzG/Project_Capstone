<?php

namespace Database\Seeders;

use App\Models\FormatSurat;
use App\Models\KategoriSurat;
use Illuminate\Database\Seeder;

class FormatSuratSeeder extends Seeder
{
    public function run(): void
    {
        $keteranganMahasiswa = KategoriSurat::where(
            'nama',
            'Surat Keterangan Mahasiswa'
        )->first();

        FormatSurat::create([
            'kategori_surat_id' => $keteranganMahasiswa->id,
            'nama_format' => 'Format Surat Keterangan Mahasiswa',
            'file_template' => 'templates/surat-keterangan-mahasiswa.docx',
            'status' => 'aktif',
        ]);

        $penelitian = KategoriSurat::where(
            'nama',
            'Surat Pengantar Penelitian'
        )->first();

        FormatSurat::create([
            'kategori_surat_id' => $penelitian->id,
            'nama_format' => 'Format Surat Pengantar Penelitian',
            'file_template' => 'templates/surat-pengantar-penelitian.docx',
            'status' => 'aktif',
        ]);

        $magang = KategoriSurat::where(
            'nama',
            'Surat Pengantar Magang'
        )->first();

        FormatSurat::create([
            'kategori_surat_id' => $magang->id,
            'nama_format' => 'Format Surat Pengantar magang',
            'file_template' => 'templates/surat-pengantar-magang.docx',
            'status' => 'aktif',
        ]);
    }
}