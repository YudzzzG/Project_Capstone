<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_surats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();

            $table->foreignId('kategori_surat_id')
                ->constrained('kategori_surats')
                ->restrictOnDelete();

            $table->string('nomor_pengajuan', 50)->unique();
            $table->date('tanggal_pengajuan');

            $table->enum('status', [
                'menunggu',
                'diterima',
                'diproses',
                'ditolak',
                'dibatalkan',
                'selesai'
            ])->default('menunggu');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surats');
    }
};