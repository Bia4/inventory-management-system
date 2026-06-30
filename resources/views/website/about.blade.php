@extends('website.layout')

@section('content')
<section class="py-4">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(37, 99, 233, 0.08);">
                    <i data-lucide="info" style="width: 12px; height: 12px; color: var(--brand-primary);"></i>
                    <span class="text-uppercase tracking-wider fw-bold" style="font-size: 10px; color: var(--brand-primary);">System Framework</span>
                </div>
                
                <h2 class="fw-extrabold mb-3" style="color: var(--brand-dark); font-size: 36px; letter-spacing: -0.03em;">TechNova Ecosystem</h2>
                <p class="text-muted mb-4" style="font-size: 16px; line-height: 1.7;">
                    TechNova Store functions as an optimized digital interface tied dynamically to an enterprise-grade Laravel Inventory Management Architecture. Every SKU, variant detail, and brand catalog item displayed across this storefront is extracted directly from live operational databases.
                </p>

                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-start gap-3">
                        <div class="p-2 rounded-3 bg-white border d-flex align-items-center justify-content-center" style="color: #10b981; border-color: #e2e8f0 !important; width: 36px; height: 36px;">
                            <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0" style="color: var(--brand-dark);">Granular Stock In/Out Tracking</h6>
                            <small class="text-muted">Dynamic tracking monitors baseline hardware shifts instantly.</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="p-2 rounded-3 bg-white border d-flex align-items-center justify-content-center" style="color: var(--brand-primary); border-color: #e2e8f0 !important; width: 36px; height: 36px;">
                            <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0" style="color: var(--brand-dark);">Low Stock Analytics Dashboard</h6>
                            <small class="text-muted">Automated triggers warn admins before items completely drop from inventory.</small>
                        </div>
                    </div>
                </div>

                <a href="{{ route('website.products') }}" class="btn btn-main">
                    Explore Available Inventory
                    <i data-lucide="layers" style="width: 16px; height: 16px;"></i>
                </a>
            </div>

            <div class="col-lg-6">
                <div class="p-4 p-md-5 rounded-4 border position-relative overflow-hidden bg-white" style="border-color: #e2e8f0 !important;">
                    <div class="position-absolute end-0 bottom-0 opacity-5 m-4">
                        <i data-lucide="database" style="width: 120px; height: 120px;"></i>
                    </div>

                    <h5 class="fw-bold mb-4" style="color: var(--brand-dark);">Core Infrastructure Parameters</h5>
                    
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background-color: var(--brand-light);">
                                <i data-lucide="package" class="text-muted mb-2" style="width: 20px;"></i>
                                <h6 class="fw-bold mb-1" style="color: var(--brand-dark); font-size: 14px;">Stock Management</h6>
                                <p class="text-muted small mb-0" style="font-size: 12px;">Real-time automated unit balance adjustments.</p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background-color: var(--brand-light);">
                                <i data-lucide="users" class="text-muted mb-2" style="width: 20px;"></i>
                                <h6 class="fw-bold mb-1" style="color: var(--brand-dark); font-size: 14px;">Supplier Network</h6>
                                <p class="text-muted small mb-0" style="font-size: 12px;">Sleek pipeline linking vendors straight to items.</p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background-color: var(--brand-light);">
                                <i data-lucide="trending-up" class="text-muted mb-2" style="width: 20px;"></i>
                                <h6 class="fw-bold mb-1" style="color: var(--brand-dark); font-size: 14px;">Audit Records</h6>
                                <p class="text-muted small mb-0" style="font-size: 12px;">Consolidated ledger summaries on general sales status.</p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background-color: var(--brand-light);">
                                <i data-lucide="shield" class="text-muted mb-2" style="width: 20px;"></i>
                                <h6 class="fw-bold mb-1" style="color: var(--brand-dark); font-size: 14px;">Secure Processing</h6>
                                <p class="text-muted small mb-0" style="font-size: 12px;">Data parameters validated comprehensively.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection