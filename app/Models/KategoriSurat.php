<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'deskripsi',
        'status',
    ];

    public function persyaratanSurats()
    {
        return $this->hasMany(PersyaratanSurat::class);
    }

    public function formatSurats()
    {
        return $this->hasMany(FormatSurat::class);
    }

    public function pengajuanSurats()
    {
        return $this->hasMany(PengajuanSurat::class);
    }
}