<?php

namespace Database\Seeders;

use App\Models\KategoriSurat;
use App\Models\PersyaratanSurat;
use Illuminate\Database\Seeder;

class PersyaratanSuratSeeder extends Seeder
{
    public function run(): void
    {
        $persyaratan = [
            'Surat Keterangan Mahasiswa' => [
                ['nama' => 'Kartu Tanda Mahasiswa', 'keterangan' => 'Upload KTM yang masih berlaku.', 'wajib' => true],
                ['nama' => 'Transkrip Nilai', 'keterangan' => 'Upload transkrip nilai terbaru.', 'wajib' => false],
            ],
            'Surat Pengantar Penelitian' => [
                ['nama' => 'Kartu Tanda Mahasiswa', 'keterangan' => 'Upload KTM yang masih berlaku.', 'wajib' => true],
                ['nama' => 'Proposal Penelitian', 'keterangan' => 'Upload proposal penelitian yang sudah disetujui.', 'wajib' => true],
                ['nama' => 'Surat Keterangan Bimbingan', 'keterangan' => 'Upload surat keterangan bimbingan dari dosen pembimbing.', 'wajib' => false],
            ],
            'Surat Pengantar Magang' => [
                ['nama' => 'Kartu Tanda Mahasiswa', 'keterangan' => 'Upload KTM yang masih berlaku.', 'wajib' => true],
                ['nama' => 'Surat Penerimaan Magang', 'keterangan' => 'Upload surat penerimaan dari perusahaan/instansi.', 'wajib' => true],
                ['nama' => 'CV / Daftar Riwayat Hidup', 'keterangan' => 'Upload CV terbaru.', 'wajib' => false],
            ],
            'Surat Lainnya' => [
                ['nama' => 'Kartu Tanda Mahasiswa', 'keterangan' => 'Upload KTM yang masih berlaku.', 'wajib' => true],
                ['nama' => 'Proposal / Dokumen Pendukung', 'keterangan' => 'Upload proposal atau dokumen pendukung pengajuan.', 'wajib' => true],
            ],
        ];

        foreach ($persyaratan as $namaKategori => $items) {
            $kategori = KategoriSurat::where('nama', $namaKategori)->first();

            if (!$kategori) {
                continue;
            }

            foreach ($items as $item) {
                PersyaratanSurat::create(array_merge($item, [
                    'kategori_surat_id' => $kategori->id,
                ]));
            }
        }
    }
}
