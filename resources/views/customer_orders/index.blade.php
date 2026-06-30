<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Customer Orders</h2>
            <p class="text-muted mb-0">Manage orders submitted from the public website.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Order Requests</x-slot>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 bg-warning-subtle">
                    <div class="card-body">
                        <p class="mb-1">Pending</p>
                        <h3 class="fw-bold">{{ $orders->where('status', 'pending')->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 bg-primary-subtle">
                    <div class="card-body">
                        <p class="mb-1">Approved</p>
                        <h3 class="fw-bold">{{ $orders->where('status', 'approved')->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 bg-success-subtle">
                    <div class="card-body">
                        <p class="mb-1">Completed</p>
                        <h3 class="fw-bold">{{ $orders->where('status', 'completed')->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 bg-danger-subtle">
                    <div class="card-body">
                        <p class="mb-1">Rejected</p>
                        <h3 class="fw-bold">{{ $orders->where('status', 'rejected')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-semibold">#{{ $order->id }}</td>

                        <td>
                            <strong>{{ $order->customer_name }}</strong>
                            <div class="text-muted small">{{ $order->customer_phone }}</div>
                        </td>

                        <td>{{ $order->product->name ?? 'N/A' }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>Rs. {{ number_format($order->total_amount, 2) }}</td>

                        <td>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($order->status == 'approved')
                                <span class="badge bg-primary">Approved</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('customer-orders.show', $order->id) }}"
                               class="btn btn-sm btn-info text-white">
                                View
                            </a>

                            <form action="{{ route('customer-orders.destroy', $order->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this order?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No customer orders found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $orders->links() }}
    </x-page-card>
</x-app-layout>