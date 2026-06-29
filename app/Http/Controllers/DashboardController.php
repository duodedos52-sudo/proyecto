<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $stats = [
            'products'      => Product::count(),
            'low_stock'     => Product::where('stock', '<=', 5)->count(),
            'sales_today'   => Sale::whereDate('created_at', $today)->count(),
            'revenue_today' => Sale::whereDate('created_at', $today)->sum('total'),
        ];

        $recentSales   = Sale::with('user')->latest()->take(6)->get();
        $lowStock      = Product::where('stock', '<=', 5)->orderBy('stock')->take(6)->get();

        return view('dashboard', compact('stats', 'recentSales', 'lowStock'));
    }
}
