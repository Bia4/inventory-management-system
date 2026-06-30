@extends('website.layout')

@section('content')
<section class="py-4">
    <div class="container">
        <div class="mb-5">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(37, 99, 233, 0.08);">
                <span class="text-uppercase tracking-wider fw-bold" style="font-size: 10px; color: var(--brand-primary);">Logistics Network</span>
            </div>
            <h2 class="fw-extrabold mb-2" style="color: var(--brand-dark); font-size: 32px;">Verified Brands</h2>
            <p class="text-muted mb-0">Browse through product lines actively tracked inside our logistics repository.</p>
        </div>

        <div class="row g-4">
            @forelse($brands as $brand)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="p-4 rounded-4 h-100 border d-flex flex-column justify-content-between transition-all bg-white" style="border-color: #e2e8f0 !important; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.01);">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="p-2 bg-light rounded-3 border d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-color: #e2e8f0 !important;">
                                    <i data-lucide="award" style="color: var(--brand-primary); width: 22px; height: 22px;"></i>
                                </div>
                                <span class="badge bg-light text-dark border px-2 py-1 rounded-2 font-monospace" style="font-size: 11px; border-color: #e2e8f0 !important;">
                                    {{ $brand->products_count }} Units
                                </span>
                            </div>

                            <h4 class="fw-bold mb-2" style="font-size: 19px; color: var(--brand-dark);">{{ $brand->name }}</h4>
                            <p class="text-muted small mb-4" style="line-height: 1.5; min-height: 45px;">
                                {{ $brand->description ?? 'Official distributor of high-fidelity components synced online.' }}
                            </p>
                        </div>

                        <a href="{{ route('website.brand.products', $brand->id) }}" class="btn w-100 d-inline-flex align-items-center justify-content-center gap-2 py-2 rounded-3 fw-semibold text-decoration-none transition-all" style="background: #f8fafc; border: 1px solid #e2e8f0; color: var(--text-main); font-size: 13px;">
                            View Catalog Items
                            <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 rounded-4 border bg-white" style="border-color: #e2e8f0 !important;">
                        <i data-lucide="package-search" class="text-muted mb-3 opacity-40" style="width: 44px; height: 44px;"></i>
                        <p class="text-muted mb-0">No corporate brands found in system records.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection