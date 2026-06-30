<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="background:#f4f6f9;">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="card shadow border-0" style="width:420px;">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold">Inventory System</h3>
                   @if (request()->routeIs('login'))
    <p class="text-muted mb-0">
        Login to continue
    </p>
@else
    <p class="text-muted mb-0">
        Create your account
    </p>
@endif
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>