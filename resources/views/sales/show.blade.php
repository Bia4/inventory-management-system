<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Sale Invoice</h2>
            <p class="text-muted mb-0">View sale and stock-out details.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Invoice: {{ $sale->invoice_no }}</x-slot>

        <div class="row mb-4">
            <div class="col-md-3">
                <strong>Customer:</strong>
                <p>{{ $sale->customer_name ?? 'Walk-in Customer' }}</p>
            </div>

            <div class="col-md-3">
                <strong>Phone:</strong>
                <p>{{ $sale->customer_phone ?? 'N/A' }}</p>
            </div>

            <div class="col-md-3">
                <strong>Date:</strong>
                <p>{{ $sale->sale_date }}</p>
            </div>

            <div class="col-md-3">
                <strong>Total:</strong>
                <p>Rs. {{ number_format($sale->total_amount, 2) }}</p>
            </div>
        </div>

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Quantity Sold</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($sale->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'N/A' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rs. {{ number_format($item->unit_price, 2) }}</td>
                        <td>Rs. {{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($sale->notes)
            <div class="alert alert-light border">
                <strong>Notes:</strong> {{ $sale->notes }}
            </div>
        @endif

        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            Back
        </a>
    </x-page-card>
</x-app-layout>