@extends('website.layout')

@section('content')
<section class="py-4">
    <div class="container">
        <div class="mb-5">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(37, 99, 233, 0.08);">
                <span class="text-uppercase tracking-wider fw-bold" style="font-size: 10px; color: var(--brand-primary);">Database Anchors</span>
            </div>
            <h2 class="fw-extrabold mb-2" style="color: var(--brand-dark); font-size: 32px;">Stock Categories</h2>
            <p class="text-muted mb-0">Explore segmented distributions maps pulled straight from live matrix inventory values.</p>
        </div>

        <div class="row g-4">
            @forelse($categories as $category)
                <div class="col-md-6 col-lg-4">
                    <div class="p-4 rounded-4 h-100 border d-flex flex-column justify-content-between transition-all bg-white" style="border-color: #e2e8f0 !important; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.01);">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="p-2 bg-light rounded-3 border d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-color: #e2e8f0 !important;">
                                    <i data-lucide="folder" style="color: var(--brand-primary); width: 22px; height: 22px;"></i>
                                </div>
                                <span class="badge bg-light text-dark border px-2 py-1 rounded-2 font-monospace" style="font-size: 11px; border-color: #e2e8f0 !important;">
                                    {{ $category->products_count }} Skus
                                </span>
                            </div>

                            <h4 class="fw-bold mb-2" style="font-size: 20px; color: var(--brand-dark);">{{ $category->name }}</h4>
                            <p class="text-muted small mb-4" style="line-height: 1.5; min-height: 45px;">
                                {{ $category->description ?? 'Explore variant models and hardware items synced straight to this channel registry.' }}
                            </p>
                        </div>

                        <a href="{{ route('website.category.products', $category->id) }}" class="btn w-100 d-inline-flex align-items-center justify-content-center gap-2 py-2 rounded-3 fw-semibold text-decoration-none transition-all" style="background: #f8fafc; border: 1px solid #e2e8f0; color: var(--text-main); font-size: 13px;">
                            Explore Category Grid
                            <i data-lucide="chevron-right" style="width: 16px; height: 16px;"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 rounded-4 border bg-white" style="border-color: #e2e8f0 !important;">
                        <i data-lucide="folder-search" class="text-muted mb-3 opacity-40" style="width: 44px; height: 44px;"></i>
                        <p class="text-muted mb-0">No categorical index logs found in backend inventory storage structures.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection