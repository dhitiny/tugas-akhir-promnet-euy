<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'tugas_id',
        'harga',

        'nama_penerima',
        'no_wa',
        'alamat',
        'kota',
        'kode_pos',

        'metode_pembayaran',
        'bukti_transfer',
        'status_pembayaran',

        'status', // kalau masih dipakai di tabel lu
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }
}
