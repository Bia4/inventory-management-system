<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h2 class="fw-bold mb-1" style="color: #0f172a; font-size: 22px; letter-spacing: -0.02em;">Welcome back, {{ Auth::user()->name }}</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">Overview of automated inventory records and system transactions.</p>
            </div>
            <div>
                <span class="badge border font-monospace text-uppercase tracking-wider px-2.5 py-1.5 rounded" style="background: #eff6ff; color: #1e40af; border-color: #bfdbfe !important; font-size: 11px;">
                    {{ Auth::user()->role }} Workspace
                </span>
            </div>
        </div>
    </x-slot>

    <style>
        .metric-accent-card {
            background: #ffffff;
            border: 1px solid #e2e8f0 !important;
            border-left: 4px solid #3b82f6 !important;
            border-radius: 6px;
            padding: 18px 20px;
        }

        .metric-accent-card.success-accent {
            border-left-color: #10b981 !important;
        }

        .metric-accent-card.danger-accent {
            border-left-color: #ef4444 !important;
            background: #fffcfc;
        }

        .data-section-card {
            background: #ffffff;
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px;
            overflow: hidden;
        }

        .table-clean th {
            background-color: #f8fafc !important;
            color: #475569;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-clean td {
            padding: 12px 16px;
            font-size: 13.5px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        .row-item-clean {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .row-item-clean:last-child {
            border-bottom: none;
        }
    </style>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="metric-accent-card">
                <small class="text-muted text-uppercase tracking-wider font-monospace d-block mb-1" style="font-size: 10px;">Products</small>
                <h4 class="fw-bold mb-0" style="color: #0f172a; font-size: 22px;">{{ $totalProducts }}</h4>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="metric-accent-card">
                <small class="text-muted text-uppercase tracking-wider font-monospace d-block mb-1" style="font-size: 10px;">Categories</small>
                <h4 class="fw-bold mb-0" style="color: #0f172a; font-size: 22px;">{{ $totalCategories }}</h4>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="metric-accent-card">
                <small class="text-muted text-uppercase tracking-wider font-monospace d-block mb-1" style="font-size: 10px;">Suppliers</small>
                <h4 class="fw-bold mb-0" style="color: #0f172a; font-size: 22px;">{{ $totalSuppliers }}</h4>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="metric-accent-card success-accent">
                <small class="text-muted text-uppercase tracking-wider font-monospace d-block mb-1" style="font-size: 10px;">Purchases</small>
                <h4 class="fw-bold mb-0" style="color: #0f172a; font-size: 22px;">{{ $totalPurchases }}</h4>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="metric-accent-card success-accent">
                <small class="text-muted text-uppercase tracking-wider font-monospace d-block mb-1" style="font-size: 10px;">Sales</small>
                <h4 class="fw-bold mb-0" style="color: #0f172a; font-size: 22px;">{{ $totalSales }}</h4>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="metric-accent-card danger-accent">
                <small class="text-danger text-uppercase tracking-wider font-monospace d-block mb-1" style="font-size: 10px; font-weight: 600;">Low Stock</small>
                <h4 class="fw-bold mb-0 text-danger" style="font-size: 22px;">{{ $lowStockProducts->count() }}</h4>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="p-3 bg-white rounded border d-flex justify-content-between align-items-center" style="border-color: #e2e8f0 !important; border-left: 4px solid #10b981 !important;">
                <div>
                    <span class="text-muted text-uppercase font-monospace tracking-wider d-block mb-1" style="font-size: 10px;">Recent Sales Volume</span>
                    <h4 class="fw-bold mb-0" style="color: #0f172a;">Rs. {{ number_format($recentSales->sum('total_amount'), 2) }}</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="p-3 bg-white rounded border d-flex justify-content-between align-items-center" style="border-color: #e2e8f0 !important; border-left: 4px solid #3b82f6 !important;">
                <div>
                    <span class="text-muted text-uppercase font-monospace tracking-wider d-block mb-1" style="font-size: 10px;">Recent Purchase Capital</span>
                    <h4 class="fw-bold mb-0" style="color: #0f172a;">Rs. {{ number_format($recentPurchases->sum('total_amount'), 2) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="data-section-card h-100">
                <div class="bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0" style="color: #0f172a;">Stock Alerts</h6>
                    <span class="badge bg-danger-subtle text-danger font-monospace rounded-1" style="font-size: 10px; padding: 4px 8px;">Action Required</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-clean align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Limit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockProducts as $product)
                                <tr>
                                    <td class="fw-medium text-dark">{{ $product->name }}</td>
                                    <td class="font-monospace fw-bold text-danger">{{ $product->quantity }}</td>
                                    <td class="font-monospace text-muted">{{ $product->low_stock_limit }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4" style="font-size: 13px;">
                                        All stock balances are complete.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="bg-light text-center py-2 border-top mt-auto">
                    <a href="{{ route('products.index') }}" class="text-decoration-none fw-medium font-monospace" style="font-size: 11px; color: #3b82f6;">
                        View All Products &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="data-section-card mb-4">
                <div class="bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold mb-0" style="color: #0f172a;">Recent Outbound Sales</h6>
                </div>
                <div>
                    @forelse($recentSales as $sale)
                        <div class="row-item-clean d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="d-block" style="color: #1e293b; font-size: 13.5px;">{{ $sale->invoice_no }}</strong>
                                <small class="text-muted" style="font-size: 11.5px;">{{ $sale->customer_name ?? 'Walk-in Customer' }}</small>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold d-block" style="color: #0f172a; font-size: 13.5px;">Rs. {{ number_format($sale->total_amount, 0) }}</span>
                                <span class="badge bg-success-subtle text-success font-monospace" style="font-size: 9px; padding: 3px 6px;">Active</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted" style="font-size: 13px;">No recorded transactions.</div>
                    @endforelse
                </div>
            </div>

            <div class="data-section-card">
                <div class="bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold mb-0" style="color: #0f172a;">Recent Inbound Purchases</h6>
                </div>
                <div>
                    @forelse($recentPurchases as $purchase)
                        <div class="row-item-clean d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="d-block" style="color: #1e293b; font-size: 13.5px;">{{ $purchase->invoice_no }}</strong>
                                <small class="text-muted" style="font-size: 11.5px;">{{ $purchase->purchase_date }}</small>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold d-block" style="color: #0f172a; font-size: 13.5px;">Rs. {{ number_format($purchase->total_amount, 0) }}</span>
                                <span class="badge bg-primary-subtle text-primary font-monospace" style="font-size: 9px; padding: 3px 6px;">Logged</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted" style="font-size: 13px;">No current purchase records.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>