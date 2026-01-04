<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\Tugas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [[
            'nama'=> 'Reworked CN',
            'gambar' => 'gambar1.png ',
            'harga' => '300.000',
            'detail' => 'Reworked hoodie with blood eyes',
            'stok' => '2',
            'tanggal_pembelian' => now()
        ]];
    Tugas::insert($data);
    }
}