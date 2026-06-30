@extends('website.layout')

@section('content')
<section class="py-5">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger mb-4">
                Please fill all required fields correctly.
            </div>
        @endif

        <div class="row g-4 align-items-start">
            <div class="col-lg-6">
                <div class="details-img-box shadow-sm">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="details-img">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                </div>
            </div>

            <div class="col-lg-6">
                <h2 class="fw-bold">{{ $product->name }}</h2>

                <p class="text-muted">
                    {{ $product->description ?? 'No description available.' }}
                </p>

                <h3 class="text-primary fw-bold mb-3">
                    Rs. {{ number_format($product->selling_price, 2) }}
                </h3>

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item">SKU: {{ $product->sku }}</li>
                    <li class="list-group-item">Category: {{ $product->category->name ?? 'N/A' }}</li>
                    <li class="list-group-item">Brand: {{ $product->brand->name ?? 'N/A' }}</li>
                    <li class="list-group-item">Available Stock: {{ $product->quantity }}</li>
                </ul>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="fw-bold mb-3">Request This Product</h4>

                        <form action="{{ route('website.order.store') }}" method="POST">
                            @csrf

                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" class="form-control">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="{{ $product->quantity }}" class="form-control" required>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Message</label>
                                    <textarea name="message" class="form-control" rows="3" placeholder="Any additional requirements...">{{ old('message') }}</textarea>
                                </div>
                            </div>

                            @if($product->quantity > 0)
                                <button class="btn btn-success">
                                    Request Order
                                </button>
                            @else
                                <button class="btn btn-secondary" disabled>
                                    Out of Stock
                                </button>
                            @endif

                            <a href="{{ route('website.products') }}" class="btn btn-outline-secondary">
                                Back to Products
                            </a>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection