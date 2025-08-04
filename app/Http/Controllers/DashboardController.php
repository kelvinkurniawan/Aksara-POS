<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller {
    public function index() {
        $today = Carbon::today();

        // Get today's sales statistics
        $todaySales = Sale::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total_amount');

        $todayTransactions = Sale::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        // Get total products
        $totalProducts = Product::where('is_active', TRUE)->count();

        // Get low stock products
        $lowStockProducts = Product::lowStock()
            ->with('category')
            ->limit(10)
            ->get();

        $lowStockCount = $lowStockProducts->count();

        // Get recent sales
        $recentSales = Sale::with('user')
            ->where('status', 'completed')
            ->latest()
            ->limit(10)
            ->get();

        $stats = [
            'todaySales'         => $todaySales,
            'todayTransactions'  => $todayTransactions,
            'availableProducts'  => $totalProducts,
            'lowStockProducts'   => $lowStockCount,
        ];

        return Inertia::render('Dashboard', [
            'stats'            => $stats,
            'lowStockProducts' => $lowStockProducts,
            'recentSales'      => $recentSales,
        ]);
    }
}
