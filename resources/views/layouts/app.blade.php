<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }

        .sidebar-link {
            display: block;
            color: #94a3b8;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 6px;
            margin-bottom: 4px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            background: #252f3f;
            color: #ffffff;
        }

        .sidebar-link.active {
            background: #3b82f6;
            color: #ffffff;
            font-weight: 600;
        }

        .panel-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        }
    </style>
</head>

<body>
    <div class="d-flex" style="min-height:100vh;">

        <aside class="text-white p-4" style="width:260px; background:#1e293b; border-right: 1px solid #334155;">
            <h5 class="fw-bold mb-4 tracking-tight text-white">Inventory Console</h5>

            <p class="text-uppercase tracking-wider font-monospace text-muted small mb-2" style="font-size: 10px; font-weight: 700;">Main</p>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('products.index') }}" class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                Products
            </a>
            <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                Categories
            </a>
            <a href="{{ route('sub-categories.index') }}" class="sidebar-link {{ request()->routeIs('subcategories.*') ? 'active' : '' }}">
                Sub-Categories
            </a>
            <a href="{{ route('brands.index') }}" class="sidebar-link {{ request()->routeIs('brands.*') ? 'active' : '' }}">
                Brands
            </a>
            <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                Suppliers
            </a>

            <p class="text-uppercase tracking-wider font-monospace text-muted small mt-4 mb-2" style="font-size: 10px; font-weight: 700;">Logistics</p>
            <a href="{{ route('purchases.index') }}" class="sidebar-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                Purchases / Stock In
            </a>
            <a href="{{ route('sales.index') }}" class="sidebar-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                Sales / Stock Out
            </a>
            <a href="{{ route('customer-orders.index') }}" class="sidebar-link {{ request()->routeIs('customer-orders.*') ? 'active' : '' }}">
                Customer Orders
            </a>
            
            <a href="{{ route('reports.stock') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                Reports
            </a>
        </aside>

        <main class="flex-grow-1 p-4" style="background-color: #f8fafc;">
            <div class="panel-card px-4 py-3 mb-4 d-flex justify-content-between align-items-center">
                <div>
                    <strong style="color: #0f172a; font-size: 14px;">{{ Auth::user()->name }}</strong>
                    <div class="text-muted font-monospace" style="font-size: 12px;">{{ Auth::user()->email }}</div>
                </div>

                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('profile.edit') }}" class="btn btn-light border btn-sm px-3 fw-medium text-secondary">
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-light border text-danger btn-sm px-3 fw-medium">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            @isset($header)
                <div class="panel-card p-4 mb-4">
                    {{ $header }}
                </div>
            
            @endisset

            {{ $slot }}
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>