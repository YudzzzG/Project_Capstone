<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_pengajuan',
        'mahasiswa_id',
        'kategori_surat_id',
        'tanggal_pengajuan',
        'status',
        'catatan',
        'catatan_admin',
        'file_surat',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function kategoriSurat()
    {
        return $this->belongsTo(KategoriSurat::class);
    }

    public function dokumenPengajuans()
    {
        return $this->hasMany(DokumenPengajuan::class);
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatusPengajuan::class);
    }
}