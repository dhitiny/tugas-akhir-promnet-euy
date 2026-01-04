<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            if (!Schema::hasColumn('tugas', 'reserved_until')) {
                $table->timestamp('reserved_until')->nullable()->after('status');
            }

            if (!Schema::hasColumn('tugas', 'reserved_by_user_id')) {
                $table->unsignedBigInteger('reserved_by_user_id')->nullable()->after('reserved_until');
            }
        });

        // pastiin ENUM status punya 'reserved'
        DB::statement("ALTER TABLE tugas MODIFY COLUMN status ENUM('available','reserved','sold') NOT NULL DEFAULT 'available'");
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            if (Schema::hasColumn('tugas', 'reserved_by_user_id')) {
                $table->dropColumn('reserved_by_user_id');
            }
            if (Schema::hasColumn('tugas', 'reserved_until')) {
                $table->dropColumn('reserved_until');
            }
        });

        DB::statement("ALTER TABLE tugas MODIFY COLUMN status ENUM('available','sold') NOT NULL DEFAULT 'available'");
    }
};
