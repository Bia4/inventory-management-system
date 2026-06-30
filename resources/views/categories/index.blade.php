<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Categories</h2>
            <p class="text-muted mb-0">Manage product categories.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Category List</x-slot>

        <x-slot name="button">
            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                + Add Category
            </a>
        </x-slot>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('categories.index') }}" class="d-flex gap-2 mb-3">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Search category...">

            <button class="btn btn-outline-primary">Search</button>

            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                Reset
            </a>
        </form>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>
                            <span class="badge bg-primary">
                                {{ $category->name }}
                            </span>
                        </td>
                        <td>{{ $category->description ?? 'No description' }}</td>
                        <td>
                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Delete this category?')"
                                        class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $categories->links() }}
    </x-page-card>
</x-app-layout>