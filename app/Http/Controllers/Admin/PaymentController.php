<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class PaymentController extends Controller
{
    public function index()
    {
        $paidOrders = Order::with('user', 'items.product')
            ->where('payment_status', 'paid')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'total_paid'    => Order::where('payment_status', 'paid')->count(),
            'total_pending' => Order::where('payment_status', 'unpaid')->count(),
            'this_month'    => Order::where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->sum('total'),
        ];

        return view('admin.payments.index', compact('paidOrders', 'stats'));
    }
}