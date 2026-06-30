@extends('website.layout')

@section('content')
<section class="py-5">
    <div class="container">
        <h2 class="section-heading">{{ $category->name }}</h2>
        <p class="text-muted mb-4">Products in this category.</p>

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

                            <a href="{{ route('website.product.details', $product->id) }}" class="btn btn-main btn-sm">
                                View / Buy
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No products in this category.</p>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</section>
@endsection