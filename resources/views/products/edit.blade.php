<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="fw-bold mb-1" style="color: #0f172a; font-size: 22px; letter-spacing: -0.02em;">Edit Product</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">Modify pricing metrics, physical stock variables, or layout classifications for this entry.</p>
            </div>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-light border btn-sm px-3 fw-medium text-secondary" style="font-size: 13px; border-radius: 6px;">
                    Back to Products
                </a>
            </div>
        </div>
    </x-slot>

    <div class="row justify-content-center my-4">
        <div class="col-xl-10">
            <div class="card border-0" style="background: #ffffff; border: 1px solid #e2e8f0 !important; border-radius: 8px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);">
                <div class="card-body p-4">
                    
                    <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Identity Block -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Product Name</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ $product->name }}" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="sku" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">SKU (Stock Keeping Unit)</label>
                                <input type="text" name="sku" id="sku" class="form-control" value="{{ $product->sku }}" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;" required>
                            </div>
                        </div>

                        <!-- Classification Block -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="category_id" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Master Category</label>
                                <select name="category_id" id="category_id" class="form-select" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;" required>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="sub_category_id" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Sub-Category Layer</label>
                                <select name="sub_category_id" id="sub_category_id" class="form-select" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;">
                                    <option value="">None</option>
                                    @foreach($subCategories as $sub)
                                        <option value="{{ $sub->id }}" {{ $product->sub_category_id == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Affiliations Block -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="brand_id" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Brand Reference</label>
                                <select name="brand_id" id="brand_id" class="form-select" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;">
                                    <option value="">None</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="supplier_id" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Supplier Node</label>
                                <select name="supplier_id" id="supplier_id" class="form-select" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;">
                                    <option value="">None</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Metrics & Pricing Block -->
                        <div class="row">
                            <div class="col-6 col-md-3 mb-4">
                                <label for="quantity" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Current Quantity</label>
                                <input type="number" name="quantity" id="quantity" value="{{ $product->quantity }}" class="form-control font-monospace" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;" required>
                            </div>
                            <div class="col-6 col-md-3 mb-4">
                                <label for="low_stock_limit" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Low Stock Limit</label>
                                <input type="number" name="low_stock_limit" id="low_stock_limit" value="{{ $product->low_stock_limit }}" class="form-control font-monospace" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;" required>
                            </div>
                            <div class="col-6 col-md-3 mb-4">
                                <label for="purchase_price" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Purchase Price</label>
                                <input type="number" step="0.01" name="purchase_price" id="purchase_price" value="{{ $product->purchase_price }}" class="form-control font-monospace" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;" required>
                            </div>
                            <div class="col-6 col-md-3 mb-4">
                                <label for="selling_price" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Selling Price</label>
                                <input type="number" step="0.01" name="selling_price" id="selling_price" value="{{ $product->selling_price }}" class="form-control font-monospace" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;" required>
                            </div>
                        </div>

                        <!-- Status & Asset Management View -->
                        <div class="row align-items-center mb-4">
                            <div class="col-md-4">
                                <label for="status" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Status Profile</label>
                                <select name="status" id="status" class="form-select" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;">
                                    <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label for="image" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Replace Asset Image</label>
                                <input type="file" name="image" id="image" class="form-control" style="border-radius: 6px; padding: 9px 14px; font-size: 14px; border-color: #cbd5e1;">
                            </div>
                            <div class="col-md-3 text-md-end mt-3 mt-md-0">
                                @if($product->image)
                                    <div class="d-inline-block p-1 border rounded" style="background: #f8fafc;">
                                        <img src="{{ asset('storage/' . $product->image) }}" width="65" height="65" class="rounded object-fit-cover d-block">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Description Area -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Extended Specifications Summary</label>
                            <textarea name="description" id="description" rows="4" class="form-control" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;">{{ $product->description }}</textarea>
                        </div>

                        <div class="pt-3 border-top d-flex justify-content-end gap-2" style="border-color: #f1f5f9 !important;">
                            <a href="{{ route('products.index') }}" class="btn btn-light border px-4 py-2 fw-medium text-secondary" style="font-size: 14px; border-radius: 6px;">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-medium" style="background: #3b82f6; border-color: #3b82f6; font-size: 14px; border-radius: 6px;">
                                Update Product Matrix
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>