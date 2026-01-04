<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\Order;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index() {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['harga'] * ($item['qty'] ?? 1));
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $id) {
        $product = Tugas::findOrFail($id);
        if (($product->status ?? 'available') !== 'available' || $product->stok < 1) {
            return back()->with('error', 'Produk tidak tersedia.');
        }
        $cart = session()->get('cart', []);
        $cart[$id] = [
            'id' => $product->id, 'nama' => $product->nama, 'harga' => $product->harga,
            'gambar' => $product->gambar, 'qty' => 1,
        ];
        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Masuk keranjang!');
    }

    public function update(Request $request, $id) {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['qty'] = 1;
            session()->put('cart', $cart);
        }
        return back();
    }

    public function remove($id) {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return back();
    }

    // FORM PENGISIAN ALAMAT
    public function checkoutForm() {
        $cart = session()->get('cart', []);
        if(empty($cart)) return redirect()->route('shop.index');
        return view('cart.checkout_form'); 
    }

    // PROSES SIMPAN TRANSAKSI
    public function checkoutStore(Request $request) {
        $cart = session()->get('cart', []);
        if(empty($cart)) return redirect()->back();

        $item = reset($cart); // Ambil barang thrift pertama

        // 1. Simpan Order
        $order = Order::create([
            'user_id' => auth()->id(),
            'tugas_id' => $item['id'],
            'harga' => $item['harga'],
            'status_pembayaran' => 'pending',
            'status' => 'waiting_payment',
        ]);

        // 2. Update Status Barang di Manajemen Produk jadi Sold
        Tugas::where('id', $item['id'])->update(['status' => 'sold', 'stok' => 0]);

        session()->forget('cart');
        return redirect()->route('pembayaran.show', $order->id);
    }

    // HALAMAN INTRUKSI PEMBAYARAN
    public function pembayaranShow($id) {
        $order = Order::with('tugas')->findOrFail($id);
        return view('cart.pembayaran', compact('order'));
    }
}