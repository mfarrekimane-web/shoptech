<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats principales
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');
        $totalOrders = Order::count();
        $totalClients = User::where('role', 'client')->count();
        $totalProducts = Product::count();

        // Stock
        $lowStockProducts = Product::where('stock', '<=', 5)->where('stock', '>', 0)->get();
        $outOfStockProducts = Product::where('stock', 0)->count();
        $totalStockValue = Product::selectRaw('SUM(price * stock) as value')->value('value');

        // Derniers arrivages
        $lastMovements = StockMovement::with('product')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Dernières commandes
        $lastOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
$topProducts = Product::withCount('orderItems')
    ->orderBy('order_items_count', 'desc')
    ->take(5)
    ->get();
        // Graphique ventes par mois
       // Graphique ventes par mois
$salesByMonth = Order::where('payment_status', 'paid')
    ->selectRaw("strftime('%m', created_at) as month, SUM(total) as total")
    ->groupBy('month')
    ->orderBy('month')
    ->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 'totalOrders', 'totalClients', 'totalProducts',
            'lowStockProducts', 'outOfStockProducts', 'totalStockValue',
            'lastMovements', 'lastOrders', 'salesByMonth'
        ));
    }
}