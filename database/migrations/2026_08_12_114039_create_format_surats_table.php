<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('format_surats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_surat_id')
                ->constrained('kategori_surats')
                ->cascadeOnDelete();

            $table->string('nama_format', 150);
            $table->string('file_template');
            $table->enum('status', ['aktif', 'tidak_aktif'])
                ->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('format_surats');
    }
};