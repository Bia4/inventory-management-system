<div class="card border-0 shadow-sm">
    @isset($title)
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">{{ $title }}</h5>

            @isset($button)
                {{ $button }}
            @endisset
        </div>
    @endisset

    <div class="card-body">
        {{ $slot }}
    </div>
</div>