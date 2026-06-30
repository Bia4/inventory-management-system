<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::latest()->paginate(10);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('status', 'active')->get();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_no' => 'required|unique:sales,invoice_no',
            'sale_date' => 'required|date',
            'product_id.*' => 'required',
            'quantity.*' => 'required|integer|min:1',
            'unit_price.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $totalAmount = 0;

            $sale = Sale::create([
                'invoice_no' => $request->invoice_no,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'sale_date' => $request->sale_date,
                'total_amount' => 0,
                'notes' => $request->notes,
            ]);

            foreach ($request->product_id as $index => $productId) {
                $product = Product::findOrFail($productId);
                $quantity = $request->quantity[$index];

                if ($product->quantity < $quantity) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'stock' => $product->name . ' has only ' . $product->quantity . ' items in stock.',
                    ]);
                }

                $unitPrice = $request->unit_price[$index];
                $subtotal = $quantity * $unitPrice;

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $product->quantity -= $quantity;
                $product->save();

                $totalAmount += $subtotal;
            }

            $sale->update(['total_amount' => $totalAmount]);
        });

        return redirect()->route('sales.index')
            ->with('success', 'Sale saved and stock reduced successfully.');
    }

    public function show(Sale $sale)
    {
        $sale->load('items.product');
        return view('sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        $sale->load('items');

        DB::transaction(function () use ($sale) {
            foreach ($sale->items as $item) {
                $product = Product::find($item->product_id);

                if ($product) {
                    $product->quantity += $item->quantity;
                    $product->save();
                }
            }

            $sale->delete();
        });

        return redirect()->route('sales.index')
            ->with('success', 'Sale deleted and stock restored successfully.');
    }
}