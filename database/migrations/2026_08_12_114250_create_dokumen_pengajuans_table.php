<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_pengajuans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengajuan_surat_id')
                ->constrained('pengajuan_surats')
                ->cascadeOnDelete();

            $table->foreignId('persyaratan_surat_id')
                ->constrained('persyaratan_surats')
                ->restrictOnDelete();

            $table->string('nama_file', 255);
            $table->string('path_file', 255);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pengajuans');
    }
};