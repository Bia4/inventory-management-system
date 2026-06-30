<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
            'totalSuppliers' => Supplier::count(),
            'totalPurchases' => Purchase::count(),
            'totalSales' => Sale::count(),

            'lowStockProducts' => Product::whereColumn('quantity', '<=', 'low_stock_limit')->get(),

            'recentProducts' => Product::latest()->take(5)->get(),
            'recentPurchases' => Purchase::latest()->take(5)->get(),
            'recentSales' => Sale::latest()->take(5)->get(),
        ]);
    }
}