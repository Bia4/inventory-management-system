<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Products</h2>
            <p class="text-muted mb-0">Manage inventory products with stock details.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Product List</x-slot>

        <x-slot name="button">
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                + Add Product
            </a>
        </x-slot>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('products.index') }}" class="d-flex gap-2 mb-3">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                   placeholder="Search product or SKU...">
            <button class="btn btn-outline-primary">Search</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" width="55" height="55"
                                         class="rounded object-fit-cover">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>

                            <td class="fw-semibold">{{ $product->name }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->category->name ?? 'N/A' }}</td>
                            <td>{{ $product->brand->name ?? 'N/A' }}</td>

                            <td>
                                {{ $product->quantity }}
                                @if($product->quantity <= $product->low_stock_limit)
                                    <span class="badge bg-danger">Low</span>
                                @endif
                            </td>

                            <td>{{ $product->selling_price }}</td>

                            <td>
                                <span class="badge {{ $product->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->links() }}
    </x-page-card>
</x-app-layout>