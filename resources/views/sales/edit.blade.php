<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Edit Sale</h2>
            <p class="text-muted mb-0">Sale editing is disabled for stock accuracy.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Edit Not Available</x-slot>

        <div class="alert alert-warning">
            Sales affect product stock. To avoid stock mismatch, editing is disabled.
            You can delete the sale and create a new corrected sale instead.
        </div>

        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            Back to Sales
        </a>
    </x-page-card>
</x-app-layout>