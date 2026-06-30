<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Sub-Categories</h2>
            <p class="text-muted mb-0">Manage product sub-categories.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Sub-Category List</x-slot>

        <x-slot name="button">
            <a href="{{ route('sub-categories.create') }}" class="btn btn-primary">
                + Add Sub-Category
            </a>
        </x-slot>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($subCategories as $sub)
                    <tr>
                        <td>{{ $sub->id }}</td>
                        <td>{{ $sub->category->name ?? 'N/A' }}</td>
                        <td><span class="badge bg-primary">{{ $sub->name }}</span></td>
                        <td>{{ $sub->description ?? 'No description' }}</td>
                        <td>
                            <a href="{{ route('sub-categories.edit', $sub->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('sub-categories.destroy', $sub->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No sub-categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $subCategories->links() }}
    </x-page-card>
</x-app-layout>