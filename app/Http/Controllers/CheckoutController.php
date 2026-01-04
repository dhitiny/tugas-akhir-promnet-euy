<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        $total = collect($cart)->sum(fn($item) => $item['harga'] * ($item['qty'] ?? 1));

        return view('checkout.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        $data = $request->validate([
            'nama_penerima' => ['required','string','max:100'],
            'no_wa'         => ['required','string','max:20'],
            'alamat'        => ['required','string','max:500'],
            'kota'          => ['required','string','max:100'],
            'kode_pos'      => ['required','string','max:10'],
            'metode_pembayaran' => ['required','in:transfer_mandiri'],
            'bukti_transfer'    => ['required','file','mimes:jpg,jpeg,png,pdf','max:2048'],
        ]);

        $userId = auth()->id() ?? null;

        // upload bukti
        $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        DB::transaction(function () use ($cart, $userId, $data, $path) {
            foreach ($cart as $item) {
                $product = Tugas::where('id', $item['id'])->lockForUpdate()->first();

                if (!$product) abort(409, 'Produk tidak ditemukan.');
                if (($product->status ?? 'available') !== 'available' || $product->stok < 1) {
                    abort(409, 'Ada produk yang sudah tidak tersedia.');
                }

                // buat order (pending)
                Order::create([
                    'user_id' => $userId,
                    'tugas_id' => $product->id,
                    'harga' => $product->harga,

                    'nama_penerima' => $data['nama_penerima'],
                    'no_wa' => $data['no_wa'],
                    'alamat' => $data['alamat'],
                    'kota' => $data['kota'],
                    'kode_pos' => $data['kode_pos'],

                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'bukti_transfer' => $path,
                    'status_pembayaran' => 'pending',

                    // kalau tabel orders lu masih punya kolom status lama, boleh isi juga:
                    'status' => 'pending',
                ]);

                // setelah pesanan dibuat -> produk jadi sold
                $product->status = 'sold';
                $product->stok = 0;
                $product->save();
            }
        });

        session()->forget('cart');

        return redirect()->route('shop.index')->with('success', 'Pesanan dibuat! Menunggu verifikasi pembayaran.');
    }
}
