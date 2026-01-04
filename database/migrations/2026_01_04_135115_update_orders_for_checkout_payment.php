<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            // 1) ubah kolom status: dari enum(['paid']) jadi enum(['pending','paid'])
            // butuh doctrine/dbal untuk change()
            $table->enum('status', ['pending', 'paid'])->default('pending')->change();

            // 2) tambah field shipping
            $table->string('nama_penerima', 100)->nullable()->after('harga');
            $table->string('no_wa', 20)->nullable()->after('nama_penerima');
            $table->text('alamat')->nullable()->after('no_wa');
            $table->string('kota', 100)->nullable()->after('alamat');
            $table->string('kode_pos', 10)->nullable()->after('kota');

            // 3) field payment
            $table->string('metode_pembayaran', 50)->nullable()->after('kode_pos'); // transfer_mandiri
            $table->string('bukti_transfer')->nullable()->after('metode_pembayaran'); // storage path
            $table->string('status_pembayaran', 20)->default('pending')->after('bukti_transfer'); // pending|paid
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // balik lagi status ke paid-only (opsional)
            $table->enum('status', ['paid'])->default('paid')->change();

            $table->dropColumn([
                'nama_penerima','no_wa','alamat','kota','kode_pos',
                'metode_pembayaran','bukti_transfer','status_pembayaran'
            ]);
        });
    }
};
