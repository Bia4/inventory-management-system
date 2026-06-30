<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function stockReport(Request $request)
    {
        $products = Product::with(['category', 'brand', 'supplier'])
            ->when($request->search, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('sku', 'like', '%' . $request->search . '%');
            })
            ->when($request->status == 'low_stock', function ($query) {
                $query->whereColumn('quantity', '<=', 'low_stock_limit');
            })
            ->latest()
            ->paginate(10);

        return view('reports.stock', compact('products'));
    }
}