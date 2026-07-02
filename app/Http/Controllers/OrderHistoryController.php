<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.history', compact('orders'));
    }

    public function show(Order $order)
    {
        if($order->user_id !== auth()->id()) {
            abort(403);
        }
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }
}