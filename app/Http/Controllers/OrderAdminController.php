<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user','tugas'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function markPaid(Order $order)
    {
        $order->status_pembayaran = 'paid';
        $order->status = 'paid'; // kalau kolom status lama masih dipakai
        $order->save();

        return back()->with('success', 'Order ditandai PAID.');
    }
}
