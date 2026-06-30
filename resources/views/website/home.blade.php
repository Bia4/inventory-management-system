@extends('website.layout')

@section('content')

<section class="position-relative py-5 overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-radius: 24px; margin: 0 12px 60px 12px; color: #ffffff;">
    <div class="position-absolute top-0 end-0 p-5 opacity-10 d-none d-lg-block">
        <i data-lucide="cpu" style="width: 240px; height: 240px;"></i>
    </div>

    <div class="container position-relative py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(37, 99, 233, 0.15); border: 1px solid rgba(37, 99, 233, 0.3);">
                    <i data-lucide="activity" style="width: 14px; height: 14px; color: #3b82f6;"></i>
                    <span class="text-uppercase tracking-wider fw-bold" style="font-size: 11px; color: #60a5fa;">Laravel Inventory Dashboard Live</span>
                </div>
                
                <h1 class="display-4 fw-extrabold mb-3 text-white">Premium Electronics Managed Intelligently</h1>
                <p class="lead text-slate-300 mb-4 opacity-75" style="max-width: 540px; font-size: 17px; font-weight: 400; line-height: 1.6;">
                    An optimized digital showcase connected fluidly to your backend inventory manager. Control products, dynamic stock updates, and incoming requests in real-time.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('website.products') }}" class="btn btn-main px-4 py-2" style="background: var(--brand-primary); color: #fff;">
                        <i data-lucide="shopping-bag" style="width: 18px; height: 18px;"></i>
                        Browse Products
                    </a>
                    <a href="{{ route('website.categories') }}" class="btn btn-link text-white text-decoration-none d-inline-flex align-items-center gap-2 fw-medium">
                        View Categories 
                        <i data-lucide="arrow-right" style="width: 16px; height: 16px;"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="p-4 p-md-5 rounded-4" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); backdrop-filter: blur(16px);">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.06);">
                            <i data-lucide="gauge" style="color: #3b82f6; width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0 text-white" style="font-size: 18px;">Live Warehouse Status</h4>
                            <small style="color: #94a3b8;">Updates on database modification</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between py-3 border-bottom" style="border-color: rgba(255,255,255,0.08) !important;">
                        <span class="d-flex align-items-center gap-2" style="color: #94a3b8;"><i data-lucide="package" style="width:16px;"></i> Active Products</span>
                        <strong class="text-white font-monospace" style="font-size: 18px;">{{ $products->count() }}</strong>
                    </div>

                    <div class="d-flex align-items-center justify-content-between py-3 border-bottom" style="border-color: rgba(255,255,255,0.08) !important;">
                        <span class="d-flex align-items-center gap-2" style="color: #94a3b8;"><i data-lucide="grid" style="width:16px;"></i> Categories</span>
                        <strong class="text-white font-monospace" style="font-size: 18px;">{{ $categories->count() }}</strong>
                    </div>

                    <div class="d-flex align-items-center justify-content-between py-3">
                        <span class="d-flex align-items-center gap-2" style="color: #94a3b8;"><i data-lucide="award" style="width:16px;"></i> Verified Brands</span>
                        <strong class="text-white font-monospace" style="font-size: 18px;">{{ $brands->count() }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mb-6">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="fw-extrabold mb-1" style="color: var(--brand-dark); font-size: 28px;">Latest Arrivals</h2>
                <p class="text-muted mb-0">Instantly synced with active backend inventory count.</p>
            </div>
            <a href="{{ route('website.products') }}" class="btn d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none fw-semibold" style="border: 1px solid #e2e8f0; background: #ffffff; color: var(--text-main); font-size: 14px;">
                Explore Catalog
                <i data-lucide="chevron-right" style="width:16px;"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="product-card h-100">
                        <div class="product-img-box position-relative">
                            <div class="position-absolute top-0 start-0 m-3">
                                @if($product->quantity > 0)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-2 font-medium" style="font-size: 11px;">In Stock</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-2 font-medium" style="font-size: 11px;">Out of Stock</span>
                                @endif
                            </div>

                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="product-img">
                            @else
                                <div class="text-center text-muted">
                                    <i data-lucide="image-off" class="d-block mx-auto mb-2 opacity-50" style="width:32px; height:32px;"></i>
                                    <span style="font-size: 12px;">No Preview</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-4 d-flex flex-column justify-content-between" style="min-height: 180px;">
                            <div>
                                <span class="text-uppercase tracking-wider text-muted fw-bold" style="font-size: 10px;">{{ $product->brand->name ?? 'Generic Vendor' }}</span>
                                <h5 class="fw-bold mt-1 text-truncate mb-2" style="color: var(--brand-dark); font-size: 16px;" title="{{ $product->name }}">{{ $product->name }}</h5>
                            </div>
                            <div>
                                <div class="d-flex align-items-center justify-content-between pt-2">
                                    <span class="fw-extrabold" style="font-size: 18px; color: var(--brand-dark);">Rs. {{ number_format($product->selling_price, 0) }}</span>
                                    <a href="{{ route('website.product.details', $product->id) }}" class="btn btn-light btn-sm rounded-2 d-inline-flex align-items-center justify-content-center p-2 border" style="width:36px; height:36px;" title="View Details">
                                        <i data-lucide="arrow-up-right" style="width: 18px; height: 18px; color: var(--text-main);"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 rounded-4 border bg-white">
                        <i data-lucide="package-search" class="text-muted mb-3 opacity-40" style="width: 48px; height:48px;"></i>
                        <p class="text-muted mb-0">No hardware found items in inventory database.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-5 my-5" style="background-color: #ffffff; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
    <div class="container">
        <div class="mb-4">
            <h2 class="fw-extrabold" style="color: var(--brand-dark); font-size: 26px;">Explore Layouts By Category</h2>
            <p class="text-muted mb-0">Segmented catalog parameters dynamically generated.</p>
        </div>

        <div class="row g-4">
            @forelse($categories as $category)
                <div class="col-md-4">
                    <div class="p-4 rounded-4 h-100 transition-all border d-flex flex-column justify-content-between" style="background: var(--brand-light); border-color: #e2e8f0 !important;">
                        <div>
                            <div class="p-2 bg-white rounded-3 border d-inline-flex align-items-center justify-content-center mb-3" style="width:40px; height:40px;">
                                <i data-lucide="folder" style="color: var(--brand-primary); width:20px;"></i>
                            </div>
                            <h4 class="fw-bold" style="font-size: 18px; color: var(--brand-dark);">{{ $category->name }}</h4>
                            <p class="text-muted small mb-4" style="line-height: 1.5;">{{ $category->description ?? 'Explore curated products assigned to this distribution channel.' }}</p>
                        </div>
                        <a href="{{ route('website.category.products', $category->id) }}" class="text-decoration-none fw-semibold small d-inline-flex align-items-center gap-1" style="color: var(--brand-primary);">
                            Explore Category 
                            <i data-lucide="chevron-right" style="width:14px;"></i>
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-muted">No configuration tags detected.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="pb-5 mb-5">
    <div class="container">
        <div class="row g-4 text-start">
            <div class="col-md-4">
                <div class="p-4 rounded-4 border bg-white h-100">
                    <i data-lucide="shield-check" class="mb-3" style="color: #10b981; width:32px; height:32px;"></i>
                    <h5 class="fw-bold" style="color: var(--brand-dark);">Verified Architecture</h5>
                    <p class="text-muted small mb-0">Products displayed are explicitly validated against systemic inventory records.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 rounded-4 border bg-white h-100">
                    <i data-lucide="refresh-cw" class="mb-3" style="color: var(--brand-primary); width:32px; height:32px;"></i>
                    <h5 class="fw-bold" style="color: var(--brand-dark);">Real-time Quantities</h5>
                    <p class="text-muted small mb-0">Stock units automatically update dynamically after logistics adjustments.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 rounded-4 border bg-white h-100">
                    <i data-lucide="file-text" class="mb-3" style="color: #f59e0b; width:32px; height:32px;"></i>
                    <h5 class="fw-bold" style="color: var(--brand-dark);">Direct Procurement</h5>
                    <p class="text-muted small mb-0">Submit purchase reservations straight to the internal management console storage layout.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection