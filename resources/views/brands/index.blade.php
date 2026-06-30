<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Brands</h2>
            <p class="text-muted mb-0">Manage product brands.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Brand List</x-slot>

        <x-slot name="button">
            <a href="{{ route('brands.create') }}" class="btn btn-primary">
                + Add Brand
            </a>
        </x-slot>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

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
                @forelse($brands as $brand)
                    <tr>
                        <td>{{ $brand->id }}</td>
                        <td><span class="badge bg-primary">{{ $brand->name }}</span></td>
                        <td>{{ $brand->description ?? 'No description' }}</td>
                        <td>
                            <a href="{{ route('brands.edit', $brand->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('brands.destroy', $brand->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">No brands found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $brands->links() }}
    </x-page-card>
</x-app-layout>