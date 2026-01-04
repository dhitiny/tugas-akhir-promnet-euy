<?php

namespace App\Http\Controllers;

use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'tugas'])
            ->latest()
            ->get();

        return view('pages.orders.index', compact('orders'));
    }
}
