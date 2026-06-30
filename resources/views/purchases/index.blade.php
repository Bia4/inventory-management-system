<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Purchases / Stock In</h2>
            <p class="text-muted mb-0">Manage product purchases and increase stock.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Purchase List</x-slot>

        <x-slot name="button">
            <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                + New Purchase
            </a>
        </x-slot>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Invoice No</th>
                    <th>Supplier</th>
                    <th>Date</th>
                    <th>Total Amount</th>
                    <th width="200">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($purchases as $purchase)
                    <tr>
                        <td class="fw-semibold">{{ $purchase->invoice_no }}</td>
                        <td>{{ $purchase->supplier->name ?? 'N/A' }}</td>
                        <td>{{ $purchase->purchase_date }}</td>
                        <td>Rs. {{ number_format($purchase->total_amount, 2) }}</td>
                        <td>
                            <a href="{{ route('purchases.show', $purchase->id) }}"
                               class="btn btn-sm btn-info text-white">
                                View
                            </a>

                            <form action="{{ route('purchases.destroy', $purchase->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Delete this purchase? Stock will be reduced.')"
                                        class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No purchases found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $purchases->links() }}
    </x-page-card>
</x-app-layout>