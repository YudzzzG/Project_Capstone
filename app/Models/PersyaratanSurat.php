<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersyaratanSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_surat_id',
        'nama',
        'keterangan',
        'wajib',
    ];

    protected $casts = [
        'wajib' => 'boolean',
    ];

    public function kategoriSurat()
    {
        return $this->belongsTo(KategoriSurat::class);
    }

    public function dokumenPengajuans()
    {
        return $this->hasMany(DokumenPengajuan::class);
    }
}