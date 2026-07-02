<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user', 'items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'total'      => Order::count(),
            'en_attente' => Order::where('status', 'en_attente')->count(),
            'confirmée'  => Order::where('status', 'confirmée')->count(),
            'livrée'     => Order::where('status', 'livrée')->count(),
            'annulée'    => Order::where('status', 'annulée')->count(),
            'revenue'    => Order::where('payment_status', 'paid')->sum('total'),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:en_attente,confirmée,expédiée,livrée,annulée'
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour avec succès !');
    }
}