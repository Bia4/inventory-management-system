<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">Edit Purchase</h2>
            <p class="text-muted mb-0">Purchase editing is disabled for stock accuracy.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Edit Not Available</x-slot>

        <div class="alert alert-warning">
            Purchase records affect product stock. To avoid stock mismatch, editing is disabled.
            You can delete the purchase and create a new corrected purchase instead.
        </div>

        <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
            Back to Purchases
        </a>
    </x-page-card>
</x-app-layout>