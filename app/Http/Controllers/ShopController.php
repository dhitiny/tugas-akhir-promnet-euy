<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    /**
     * =========================
     * LIST PRODUK (POV PENGUNJUNG)
     * =========================
     */
    public function index()
{
    // Cuma nampilin barang yang statusnya 'available'
    $items = \App\Models\Tugas::available()->get();
    return view('shop.index', compact('items'));
}

    /**
     * =========================
     * DETAIL PRODUK
     * =========================
     */
    public function show($id)
{
    Tugas::releaseExpiredReserves();

    $item = Tugas::findOrFail($id);

    $isReserved = ($item->status === 'reserved')
        && $item->reserved_until
        && now()->lt($item->reserved_until);

    return view('shop.show', compact('item', 'isReserved'));
}


    /**
     * =========================
     * CHECKOUT LANGSUNG (NON CART)
     * (boleh dipakai / optional)
     * =========================
     */
    public function checkout($id)
    {
        DB::transaction(function () use ($id) {

            $item = Tugas::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->status !== 'available' || $item->stok < 1) {
                abort(409, 'Produk sudah tidak tersedia');
            }

            Order::create([
                'user_id'  => auth()->id(),
                'tugas_id' => $item->id,
                'harga'    => $item->harga,
                'status'   => 'paid',
            ]);

            $item->update([
                'status' => 'sold',
                'stok'   => 0,
            ]);
        });

        return redirect()
            ->route('shop.index')
            ->with('success', 'Checkout berhasil!');
    }
}
