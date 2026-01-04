<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('tugas', function (Blueprint $table) {
        $table->enum('status', ['available', 'sold'])
              ->default('available')
              ->after('stok');
    });
}

public function down()
{
    Schema::table('tugas', function (Blueprint $table) {
        $table->dropColumn('status');
    });
}

};
