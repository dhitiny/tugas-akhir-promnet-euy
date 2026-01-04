<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('nama_penerima')->nullable();
            $table->string('no_wa')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('kode_pos', 10)->nullable();

            $table->string('metode_pembayaran')->default('transfer_mandiri');
            $table->string('bukti_transfer')->nullable(); // path file
            $table->string('status_pembayaran')->default('pending'); // pending/paid/rejected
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
