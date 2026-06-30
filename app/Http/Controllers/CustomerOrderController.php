<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class CustomerOrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email',
            'quantity' => 'required|integer|min:1',
            'message' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);

        CustomerOrder::create([
            'product_id' => $product->id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'quantity' => $request->quantity,
            'total_amount' => $product->selling_price * $request->quantity,
            'status' => 'pending',
            'message' => $request->message,
        ]);

        return back()->with('success', 'Your order request has been submitted successfully.');
    }

    public function index()
    {
        $orders = CustomerOrder::with('product')->latest()->paginate(10);
        return view('customer_orders.index', compact('orders'));
    }

    public function show(CustomerOrder $customerOrder)
    {
        $customerOrder->load('product');
        return view('customer_orders.show', compact('customerOrder'));
    }

    public function updateStatus(Request $request, CustomerOrder $customerOrder)
{
    $request->validate([
        'status' => 'required|in:pending,approved,completed,rejected',
    ]);

    DB::transaction(function () use ($request, $customerOrder) {
        if ($request->status === 'completed' && $customerOrder->status !== 'completed') {

            $product = $customerOrder->product;

            if ($product->quantity < $customerOrder->quantity) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'stock' => 'Not enough stock available to complete this order.',
                ]);
            }

            $sale = Sale::create([
                'invoice_no' => 'WEB-' . time(),
                'customer_name' => $customerOrder->customer_name,
                'customer_phone' => $customerOrder->customer_phone,
                'sale_date' => now()->toDateString(),
                'total_amount' => $customerOrder->total_amount,
                'notes' => 'Website customer order #' . $customerOrder->id,
            ]);

            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $product->id,
                'quantity' => $customerOrder->quantity,
                'unit_price' => $product->selling_price,
                'subtotal' => $customerOrder->total_amount,
            ]);

            $product->quantity -= $customerOrder->quantity;
            $product->save();
        }

        $customerOrder->update([
            'status' => $request->status,
        ]);
    });

    return back()->with('success', 'Order status updated successfully.');
}

    public function destroy(CustomerOrder $customerOrder)
    {
        $customerOrder->delete();

        return redirect()->route('customer-orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}