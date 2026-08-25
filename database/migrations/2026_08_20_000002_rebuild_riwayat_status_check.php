<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE TABLE "riwayat_status_pengajuans_new" (
            "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            "pengajuan_surat_id" INTEGER NOT NULL,
            "status" VARCHAR(20) NOT NULL,
            "catatan" TEXT NULL,
            "updated_by" INTEGER NULL,
            "created_at" TIMESTAMP NULL,
            "updated_at" TIMESTAMP NULL,
            CONSTRAINT "riwayat_status_pengajuans_status_check" CHECK ("status" IN (\'menunggu\', \'diterima\', \'diproses\', \'ditolak\', \'dibatalkan\', \'selesai\')),
            CONSTRAINT "riwayat_status_pengajuans_updated_by_foreign" FOREIGN KEY ("updated_by") REFERENCES "users" ("id") ON DELETE SET NULL
        )');

        DB::statement('INSERT INTO "riwayat_status_pengajuans_new" ("id", "pengajuan_surat_id", "status", "catatan", "updated_by", "created_at", "updated_at") SELECT "id", "pengajuan_surat_id", "status", "catatan", "updated_by", "created_at", "updated_at" FROM "riwayat_status_pengajuans"');
        DB::statement('DROP TABLE "riwayat_status_pengajuans"');
        DB::statement('ALTER TABLE "riwayat_status_pengajuans_new" RENAME TO "riwayat_status_pengajuans"');
    }

    public function down(): void
    {
        //
    }
};
