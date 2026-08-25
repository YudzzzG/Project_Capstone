<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persyaratan_surats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_surat_id')
                ->constrained('kategori_surats')
                ->cascadeOnDelete();

            $table->string('nama', 150);
            $table->text('keterangan')->nullable();
            $table->boolean('wajib')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persyaratan_surats');
    }
};