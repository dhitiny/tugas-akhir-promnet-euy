<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = ['nama', 'gambar', 'harga', 'detail','stok','status','tanggal_pembelian','reserved_until'];

    public function scopeAvailable($query)
{
    return $query->where('status', 'available');
}

public function scopeNotExpiredReserve($query)
{
    return $query->where(function ($q) {
        $q->whereNull('reserved_until')
          ->orWhere('reserved_until', '>', now());
    });
}

// auto-release kalau expired
public static function releaseExpiredReserves(): void
{
    DB::table('tugas')
        ->where('status', 'reserved')
        ->whereNotNull('reserved_until')
        ->where('reserved_until', '<=', now())
        ->update([
            'status' => 'available',
            'reserved_until' => null,
            'reserved_by_user_id' => null,
            'updated_at' => now(),
        ]);
}

    protected $casts = [
    'reserved_until' => 'datetime',
];

}
