@extends('website.layout')

@section('content')
<section class="py-5">
    <div class="container">
        <h2 class="section-heading mb-2">Products</h2>
        <p class="text-muted mb-4">Browse all available products.</p>

        <form method="GET" action="{{ route('website.products') }}" class="row g-2 mb-4">
            <div class="col-md-10">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search product or SKU...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-main w-100">Search</button>
            </div>
        </form>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="product-card h-100">
                        <div class="product-img-box">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="product-img">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </div>

                        <div class="card-body p-3">
                            <small class="text-muted">{{ $product->brand->name ?? 'No Brand' }}</small>
                            <h5 class="fw-bold mt-1">{{ $product->name }}</h5>
                            <p class="fw-bold text-primary mb-2">Rs. {{ number_format($product->selling_price, 2) }}</p>

                            @if($product->quantity > 0)
                                <span class="badge bg-success mb-3">In Stock</span>
                            @else
                                <span class="badge bg-danger mb-3">Out of Stock</span>
                            @endif

                            <br>

                            <a href="{{ route('website.product.details', $product->id) }}" class="btn btn-main btn-sm">
                                View / Buy
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No products found.</p>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</section>
@endsection