<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE TABLE "pengajuan_surats_new" (
            "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            "mahasiswa_id" INTEGER NOT NULL,
            "kategori_surat_id" INTEGER NOT NULL,
            "nomor_pengajuan" VARCHAR(50) NOT NULL,
            "tanggal_pengajuan" DATE NOT NULL,
            "status" VARCHAR(20) NOT NULL DEFAULT \'menunggu\',
            "catatan" TEXT NULL,
            "catatan_admin" TEXT NULL,
            "created_at" TIMESTAMP NULL,
            "updated_at" TIMESTAMP NULL,
            CONSTRAINT "pengajuan_surats_nomor_pengajuan_unique" UNIQUE ("nomor_pengajuan"),
            CONSTRAINT "pengajuan_surats_status_check" CHECK ("status" IN (\'menunggu\', \'diterima\', \'diproses\', \'ditolak\', \'dibatalkan\', \'selesai\'))
        )');

        DB::statement('INSERT INTO "pengajuan_surats_new" ("id", "mahasiswa_id", "kategori_surat_id", "nomor_pengajuan", "tanggal_pengajuan", "status", "catatan", "catatan_admin", "created_at", "updated_at") SELECT "id", "mahasiswa_id", "kategori_surat_id", "nomor_pengajuan", "tanggal_pengajuan", "status", "catatan", NULL, "created_at", "updated_at" FROM "pengajuan_surats"');
        DB::statement('DROP TABLE "pengajuan_surats"');
        DB::statement('ALTER TABLE "pengajuan_surats_new" RENAME TO "pengajuan_surats"');
    }

    public function down(): void
    {
        DB::statement('CREATE TABLE "pengajuan_surats_old" (
            "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            "mahasiswa_id" INTEGER NOT NULL,
            "kategori_surat_id" INTEGER NOT NULL,
            "nomor_pengajuan" VARCHAR(50) NOT NULL,
            "tanggal_pengajuan" DATE NOT NULL,
            "status" VARCHAR(20) NOT NULL DEFAULT \'diterima\',
            "catatan" TEXT NULL,
            "created_at" TIMESTAMP NULL,
            "updated_at" TIMESTAMP NULL,
            CONSTRAINT "pengajuan_surats_nomor_pengajuan_unique" UNIQUE ("nomor_pengajuan"),
            CONSTRAINT "pengajuan_surats_status_check" CHECK ("status" IN (\'diterima\', \'diproses\', \'ditolak\', \'selesai\'))
        )');

        DB::statement('INSERT INTO "pengajuan_surats_old" ("id", "mahasiswa_id", "kategori_surat_id", "nomor_pengajuan", "tanggal_pengajuan", "status", "catatan", "created_at", "updated_at") SELECT "id", "mahasiswa_id", "kategori_surat_id", "nomor_pengajuan", "tanggal_pengajuan", "status", "catatan", "created_at", "updated_at" FROM "pengajuan_surats"');
        DB::statement('DROP TABLE "pengajuan_surats"');
        DB::statement('ALTER TABLE "pengajuan_surats_old" RENAME TO "pengajuan_surats"');
    }
};
