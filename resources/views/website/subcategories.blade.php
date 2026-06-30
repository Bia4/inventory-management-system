@extends('website.layout')

@section('content')
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-2">Sub-Categories</h2>
        <p class="text-muted mb-4">Browse product sub-categories.</p>

        <div class="row g-4">
            @forelse($subCategories as $sub)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h4 class="fw-bold">{{ $sub->name }}</h4>
                            <p class="text-muted mb-1">Category: {{ $sub->category->name ?? 'N/A' }}</p>
                            <p class="text-muted">{{ $sub->description ?? 'Products available in this sub-category.' }}</p>
                            <span class="badge bg-primary">{{ $sub->products_count }} Products</span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No sub-categories found.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection