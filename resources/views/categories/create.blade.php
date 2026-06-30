<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="fw-bold mb-1" style="color: #0f172a; font-size: 22px; letter-spacing: -0.02em;">Add New Category</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">Create a new master classification group for inventory cataloging.</p>
            </div>
            <div>
                <a href="{{ route('categories.index') }}" class="btn btn-light border btn-sm px-3 fw-medium text-secondary" style="font-size: 13px; border-radius: 6px;">
                    Back to Categories
                </a>
            </div>
        </div>
    </x-slot>

    <div class="row justify-content-center my-4">
        <div class="col-xl-8">
            <div class="card border-0" style="background: #ffffff; border: 1px solid #e2e8f0 !important; border-radius: 8px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);">
                <div class="card-body p-4">
                    
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Category Name</label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="e.g., Electronics, Automotive, Apparel" 
                                   value="{{ old('name') }}" 
                                   style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;"
                                   required>
                            @error('name')
                                <div class="invalid-feedback font-monospace mt-1" style="font-size: 11.5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold mb-1.5" style="color: #334155; font-size: 13.5px;">Description (Optional)</label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="4" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="Provide a brief summary detailing the parameters of this grouping..."
                                      style="border-radius: 6px; padding: 10px 14px; font-size: 14px; border-color: #cbd5e1;">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback font-monospace mt-1" style="font-size: 11.5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="pt-3 border-top d-flex justify-content-end gap-2" style="border-color: #f1f5f9 !important;">
                            <a href="{{ route('categories.index') }}" class="btn btn-light border px-4 py-2 fw-medium text-secondary" style="font-size: 14px; border-radius: 6px;">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-medium" style="background: #3b82f6; border-color: #3b82f6; font-size: 14px; border-radius: 6px;">
                                Save Category
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>