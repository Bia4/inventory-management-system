<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Order Details</h2>
            <p class="text-muted mb-0">View order information and update status.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Order #{{ $customerOrder->id }}</x-slot>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 bg-light h-100">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Customer Information</h5>
                        <p><strong>Name:</strong> {{ $customerOrder->customer_name }}</p>
                        <p><strong>Phone:</strong> {{ $customerOrder->customer_phone }}</p>
                        <p><strong>Email:</strong> {{ $customerOrder->customer_email ?? 'N/A' }}</p>
                        <p><strong>Message:</strong> {{ $customerOrder->message ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 bg-light h-100">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Product Information</h5>
                        <p><strong>Product:</strong> {{ $customerOrder->product->name ?? 'N/A' }}</p>
                        <p><strong>Current Stock:</strong> {{ $customerOrder->product->quantity ?? 0 }}</p>
                        <p><strong>Order Quantity:</strong> {{ $customerOrder->quantity }}</p>
                        <p><strong>Total:</strong> Rs. {{ number_format($customerOrder->total_amount, 2) }}</p>

                        <p>
                            <strong>Status:</strong>
                            <span class="badge 
                                @if($customerOrder->status == 'pending') bg-warning text-dark
                                @elseif($customerOrder->status == 'approved') bg-primary
                                @elseif($customerOrder->status == 'completed') bg-success
                                @else bg-danger
                                @endif">
                                {{ ucfirst($customerOrder->status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-4">

        <form method="POST" action="{{ route('customer-orders.status', $customerOrder->id) }}">
            @csrf
            @method('PATCH')

            <label class="form-label fw-semibold">Update Order Status</label>

            <div class="d-flex gap-2">
                <select name="status" class="form-select" style="max-width:300px;">
                    <option value="pending" {{ $customerOrder->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $customerOrder->status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="completed" {{ $customerOrder->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="rejected" {{ $customerOrder->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>

                <button class="btn btn-primary">
                    Update Status
                </button>
            </div>
        </form>

        <a href="{{ route('customer-orders.index') }}" class="btn btn-secondary mt-4">
            Back to Orders
        </a>
    </x-page-card>
</x-app-layout>