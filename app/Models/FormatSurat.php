<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormatSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_surat_id',
        'nama_format',
        'file_template',
        'status',
    ];

    public function kategoriSurat()
    {
        return $this->belongsTo(KategoriSurat::class);
    }
}