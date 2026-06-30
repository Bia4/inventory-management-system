<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier')->latest()->paginate(10);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();

        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_no' => 'required|unique:purchases,invoice_no',
            'supplier_id' => 'required',
            'purchase_date' => 'required|date',
            'product_id.*' => 'required',
            'quantity.*' => 'required|integer|min:1',
            'unit_price.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $totalAmount = 0;

            $purchase = Purchase::create([
                'invoice_no' => $request->invoice_no,
                'supplier_id' => $request->supplier_id,
                'purchase_date' => $request->purchase_date,
                'total_amount' => 0,
                'notes' => $request->notes,
            ]);

            foreach ($request->product_id as $index => $productId) {
                $quantity = $request->quantity[$index];
                $unitPrice = $request->unit_price[$index];
                $subtotal = $quantity * $unitPrice;

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $product = Product::find($productId);
                $product->quantity += $quantity;
                $product->purchase_price = $unitPrice;
                $product->save();

                $totalAmount += $subtotal;
            }

            $purchase->update([
                'total_amount' => $totalAmount,
            ]);
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase saved and stock updated successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product']);
        return view('purchases.show', compact('purchase'));
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->load('items');

        DB::transaction(function () use ($purchase) {
            foreach ($purchase->items as $item) {
                $product = Product::find($item->product_id);

                if ($product) {
                    $product->quantity -= $item->quantity;

                    if ($product->quantity < 0) {
                        $product->quantity = 0;
                    }

                    $product->save();
                }
            }

            $purchase->delete();
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase deleted and stock adjusted successfully.');
    }
}