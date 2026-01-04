<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('nama_penerima', 100)->nullable()->after('harga');
            $table->string('no_wa', 20)->nullable()->after('nama_penerima');
            $table->text('alamat')->nullable()->after('no_wa');
            $table->string('kota', 100)->nullable()->after('alamat');
            $table->string('kode_pos', 10)->nullable()->after('kota');

            $table->string('metode_pembayaran', 50)->nullable()->after('kode_pos');
            $table->string('bukti_transfer')->nullable()->after('metode_pembayaran');

            $table->string('status_pembayaran', 20)->default('pending')->after('bukti_transfer');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'nama_penerima','no_wa','alamat','kota','kode_pos',
                'metode_pembayaran','bukti_transfer','status_pembayaran'
            ]);
        });
    }
};
