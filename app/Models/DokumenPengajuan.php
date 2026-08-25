<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenPengajuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengajuan_surat_id',
        'persyaratan_surat_id',
        'nama_file',
        'path_file',
    ];

    public function pengajuanSurat()
    {
        return $this->belongsTo(PengajuanSurat::class);
    }

    public function persyaratanSurat()
    {
        return $this->belongsTo(PersyaratanSurat::class);
    }
}