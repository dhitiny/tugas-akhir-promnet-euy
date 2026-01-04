<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) tambah kolom reserved_until (buat timer 5 menit)
        Schema::table('tugas', function (Blueprint $table) {
            if (!Schema::hasColumn('tugas', 'reserved_until')) {
                $table->timestamp('reserved_until')->nullable()->after('status');
            }
        });

        // 2) UBAH ENUM status biar ada 'reserved'
        // (sesuaikan list enum lu kalau beda)
        DB::statement("ALTER TABLE tugas MODIFY COLUMN status ENUM('available','reserved','sold') NOT NULL DEFAULT 'available'");
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            if (Schema::hasColumn('tugas', 'reserved_until')) {
                $table->dropColumn('reserved_until');
            }
        });

        DB::statement("ALTER TABLE tugas MODIFY COLUMN status ENUM('available','sold') NOT NULL DEFAULT 'available'");
    }
};
