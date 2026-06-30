<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Stock Report</h2>
            <p class="text-muted mb-0">View current stock, low stock, and product inventory details.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Inventory Stock Report</x-slot>

        <form method="GET" action="{{ route('reports.stock') }}" class="row g-2 mb-3">
            <div class="col-md-6">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Search product or SKU...">
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Products</option>
                    <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>
                        Low Stock Only
                    </option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('reports.stock') }}" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Supplier</th>
                        <th>Stock</th>
                        <th>Low Limit</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="fw-semibold">{{ $product->name }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->category->name ?? 'N/A' }}</td>
                            <td>{{ $product->brand->name ?? 'N/A' }}</td>
                            <td>{{ $product->supplier->name ?? 'N/A' }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->low_stock_limit }}</td>
                            <td>
                                @if($product->quantity <= $product->low_stock_limit)
                                    <span class="badge bg-danger">Low Stock</span>
                                @else
                                    <span class="badge bg-success">Available</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No stock records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->links() }}
    </x-page-card>
</x-app-layout>