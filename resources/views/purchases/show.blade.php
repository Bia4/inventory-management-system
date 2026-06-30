<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Purchase Details</h2>
            <p class="text-muted mb-0">View purchase invoice and stock details.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Invoice: {{ $purchase->invoice_no }}</x-slot>

        <div class="row mb-4">
            <div class="col-md-4">
                <strong>Supplier:</strong>
                <p>{{ $purchase->supplier->name ?? 'N/A' }}</p>
            </div>

            <div class="col-md-4">
                <strong>Date:</strong>
                <p>{{ $purchase->purchase_date }}</p>
            </div>

            <div class="col-md-4">
                <strong>Total:</strong>
                <p>Rs. {{ number_format($purchase->total_amount, 2) }}</p>
            </div>
        </div>

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($purchase->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'N/A' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rs. {{ number_format($item->unit_price, 2) }}</td>
                        <td>Rs. {{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($purchase->notes)
            <div class="alert alert-light border">
                <strong>Notes:</strong> {{ $purchase->notes }}
            </div>
        @endif

        <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
            Back
        </a>
    </x-page-card>
</x-app-layout>