<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNova Store</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --brand-primary: #2563eb;
            --brand-dark: #0f172a;
            --brand-light: #f8fafc;
            --text-main: #334155;
            --text-muted: #64748b;
        }

        body {
            background-color: var(--brand-light);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand, .section-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.02em;
        }

        /* Fixed Premium Header Blur Effect */
        .navbar {
            padding: 16px 0;
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(241, 245, 249, 1);
        }

        .navbar-brand {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark) !important;
        }

        .navbar-brand span {
            color: var(--brand-primary);
        }

        .nav-link {
            font-size: 15px;
            font-weight: 500;
            color: var(--text-main) !important;
            padding: 6px 12px !important;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-item.active .nav-link {
            color: var(--brand-primary) !important;
            background: rgba(37, 99, 233, 0.05);
        }

        /* Refined, smooth modern actions */
        .btn-main {
            background: var(--brand-dark);
            color: #ffffff;
            font-weight: 500;
            font-size: 14px;
            border-radius: 8px;
            padding: 10px 20px;
            border: 1px solid transparent;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-main:hover {
            background: #1e293b;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }

        /* Clean Card Design Elements for Child Views */
        .product-card {
            border: 1px solid #f1f5f9;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
            overflow: hidden;
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .product-img-box {
            height: 240px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
        }

        .product-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        /* Premium Minimalist Footer */
        footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            color: var(--text-main);
        }
        
        .footer-brand {
            font-size: 20px;
            font-weight: 800;
            color: var(--brand-dark);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('website.home') }}">
            <i data-lucide="layers" style="color: var(--brand-primary); width: 24px; height: 24px;"></i>
            Tech<span>Nova</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <i data-lucide="menu" style="color: var(--brand-dark);"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('website.home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('website.products') }}">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('website.categories') }}">Categories</a></li>
                 <li class="nav-item"><a class="nav-link" href="{{ route('website.subcategories') }}">Sub-categories</a></li>
                
                <li class="nav-item"><a class="nav-link" href="{{ route('website.brands') }}">Brands</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('website.about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('website.contact') }}">Contact</a></li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="btn btn-main" href="{{ route('login') }}">
                        <i data-lucide="user" style="width: 16px; height: 16px;"></i>
                        Admin Panel
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-5">
    @yield('content')
</main>

<footer class="py-5 mt-auto">
    <div class="container">
        <div class="row align-items-center justify-content-between g-4">
            <div class="col-md-6 text-center text-md-start">
                <div class="footer-brand mb-2">Tech<span>Nova</span></div>
                <p class="text-muted small mb-0">Connected live to the Laravel Inventory Management Hub.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="text-muted small mb-0">&copy; {{ date('Y') }} TechNova Store. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Initialize Lucide SVG icons seamlessly
    lucide.createIcons();
</script>

</body>
</html>