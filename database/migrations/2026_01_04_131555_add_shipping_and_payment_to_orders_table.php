<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // SHIPPING
            if (!Schema::hasColumn('orders', 'nama_penerima')) {
                $table->string('nama_penerima', 100)->nullable()->after('harga');
                $table->string('no_wa', 20)->nullable()->after('nama_penerima');
                $table->text('alamat')->nullable()->after('no_wa');
                $table->string('kota', 100)->nullable()->after('alamat');
                $table->string('kode_pos', 10)->nullable()->after('kota');
            }

            // PAYMENT
            if (!Schema::hasColumn('orders', 'metode_pembayaran')) {
                $table->string('metode_pembayaran', 50)->nullable()->after('kode_pos'); // transfer_mandiri
                $table->string('bukti_transfer')->nullable()->after('metode_pembayaran'); // path file
                $table->string('status_pembayaran', 20)->default('pending')->after('bukti_transfer'); // pending|paid
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = [
                'nama_penerima','no_wa','alamat','kota','kode_pos',
                'metode_pembayaran','bukti_transfer','status_pembayaran'
            ];

            foreach ($cols as $c) {
                if (Schema::hasColumn('orders', $c)) $table->dropColumn($c);
            }
        });
    }
};
