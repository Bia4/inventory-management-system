<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Sales / Stock Out</h2>
            <p class="text-muted mb-0">Manage sales invoices and reduce stock.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Sales List</x-slot>

        <x-slot name="button">
            <a href="{{ route('sales.create') }}" class="btn btn-primary">
                + New Sale
            </a>
        </x-slot>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @error('stock')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Invoice No</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total Amount</th>
                    <th width="200">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td class="fw-semibold">{{ $sale->invoice_no }}</td>
                        <td>{{ $sale->customer_name ?? 'Walk-in Customer' }}</td>
                        <td>{{ $sale->sale_date }}</td>
                        <td>Rs. {{ number_format($sale->total_amount, 2) }}</td>
                        <td>
                            <a href="{{ route('sales.show', $sale->id) }}"
                               class="btn btn-sm btn-info text-white">
                                View
                            </a>

                            <form action="{{ route('sales.destroy', $sale->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Delete this sale? Stock will be restored.')"
                                        class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No sales found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $sales->links() }}
    </x-page-card>
</x-app-layout>