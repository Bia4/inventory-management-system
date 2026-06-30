<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="fw-bold mb-1" style="color: #0f172a; font-size: 22px; letter-spacing: -0.02em;">Add New Sub-Category</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">Create a secondary classification layer mapped to a master parent category.</p>
            </div>
            <div>
                <a href="{{ route('sub-categories.index') }}" class="btn btn-light border btn-sm px-3 fw-medium text-secondary" style="font-size: 13px; border-radius: 6px;">
                    Back to Sub-Categories
                </a>
            </div>
        </div>
    </x-slot>

    <div class="row justify-content-center my-4">
        <div class="col-xl-8">
            <div class="card border-0" style="background: #ffffff; border: 1px solid #e2e8f0 !important; border-radius: 8px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);">
                <div class="card-body p-4">
                    
                    <form method="POST" action="{{ route('sub-categories.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Parent Category</label>
                            <select name="category_id" id="category_id" class="form-select" style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;" required>
                                <option value="" disabled selected>Select master category...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Sub-Category Name</label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   class="form-control" 
                                   placeholder="e.g., Laptops, Wireles Audio, Formal Shirts" 
                                   style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Description (Optional)</label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="4" 
                                      class="form-control" 
                                      placeholder="Provide descriptive log details regarding this secondary catalog tier..."
                                      style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;"></textarea>
                        </div>

                        <div class="pt-3 border-top d-flex justify-content-end gap-2" style="border-color: #f1f5f9 !important;">
                            <a href="{{ route('sub-categories.index') }}" class="btn btn-light border px-4 py-2 fw-medium text-secondary" style="font-size: 14px; border-radius: 6px;">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-medium" style="background: #3b82f6; border-color: #3b82f6; font-size: 14px; border-radius: 6px;">
                                Save Sub-Category
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>