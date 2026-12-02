<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="analytics-endpoint" content="{{ route('analytics.track') }}">
    @stack('meta')
    <title>@yield('title', 'PokéPrint 3D — Tienda de Figuras 3D de Pokémon')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --poke-red: #e63946;
            --poke-red-dark: #c81d25;
            --poke-yellow: #ffb703;
            --poke-navy: #1d2432;
            --poke-bg: #f6f7fb;
            --poke-card: #ffffff;
            --poke-border: #e6eaf2;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--poke-bg);
            color: var(--poke-navy);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, .brand-font {
            font-family: 'Fredoka', 'Plus Jakarta Sans', sans-serif;
        }

        .navbar-poke {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--poke-border);
        }

        .brand-badge {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(180deg, var(--poke-red) 0%, var(--poke-red) 46%, #1d2432 46%, #1d2432 54%, #ffffff 54%, #ffffff 100%);
            border: 2.5px solid #1d2432;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: 0 4px 12px rgba(230, 57, 70, 0.22);
        }

        .brand-badge::after {
            content: '';
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #fff;
            border: 2.5px solid #1d2432;
        }

        .btn-poke {
            background-color: var(--poke-red);
            border-color: var(--poke-red);
            color: #fff;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.6rem 1.4rem;
            transition: all 0.2s ease;
        }

        .btn-poke:hover {
            background-color: var(--poke-red-dark);
            border-color: var(--poke-red-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(230, 57, 70, 0.25);
        }

        .btn-poke-outline {
            border: 2px solid var(--poke-navy);
            color: var(--poke-navy);
            font-weight: 600;
            border-radius: 999px;
            padding: 0.55rem 1.35rem;
            background: transparent;
            transition: all 0.2s ease;
        }

        .btn-poke-outline:hover {
            background: var(--poke-navy);
            color: #fff;
        }

        .hero-box {
            background: linear-gradient(135deg, #fff5f5 0%, #fffbeb 55%, #eef4ff 100%);
            border: 1px solid var(--poke-border);
            border-radius: 2rem;
            overflow: hidden;
        }

        .poke-card {
            background: var(--poke-card);
            border: 1px solid var(--poke-border);
            border-radius: 1.35rem;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
            overflow: hidden;
        }

        .poke-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(29, 36, 50, 0.08);
            border-color: #d0d8e8;
        }

        .poke-img-stage {
            background: radial-gradient(circle at 50% 45%, #ffffff 0%, #f1f4f9 100%);
            aspect-ratio: 1 / 1;
            overflow: hidden;
            position: relative;
        }

        .poke-img-stage img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }

        .poke-card:hover .poke-img-stage img {
            transform: scale(1.05);
        }

        .cat-pill {
            background: #fff;
            border: 1px solid var(--poke-border);
            border-radius: 999px;
            padding: 0.55rem 1.15rem;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--poke-navy);
            text-decoration: none;
            transition: all 0.18s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .cat-pill:hover, .cat-pill.active {
            background: var(--poke-red);
            border-color: var(--poke-red);
            color: #fff;
            box-shadow: 0 6px 14px rgba(230, 57, 70, 0.2);
        }

        .soft-panel {
            background: #fff;
            border: 1px solid var(--poke-border);
            border-radius: 1.35rem;
        }

        footer {
            background: #ffffff;
            border-top: 1px solid var(--poke-border);
            margin-top: auto;
        }
    </style>
</head>
<body>
    @php
        $cartCount = 0;
        if (auth()->check()) {
            $activeCart = auth()->user()->activeCart()->with('items')->first();
            $cartCount = $activeCart ? $activeCart->total_items : 0;
        }
    @endphp

    <nav class="navbar navbar-expand-lg navbar-poke sticky-top py-2.5">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2.5 fw-bold" href="{{ route('home') }}" data-track="nav_logo">
                <span class="brand-badge"></span>
                <span class="brand-font fs-4 text-dark">Poké<span style="color: var(--poke-red);">Print</span> 3D</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto ms-lg-4 gap-lg-2 fw-medium">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'text-danger fw-semibold' : 'text-dark' }}" href="{{ route('home') }}" data-track="nav_home">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'text-danger fw-semibold' : 'text-dark' }}" href="{{ route('products.index') }}" data-track="nav_catalog">Figuras 3D</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('orders.*') ? 'text-danger fw-semibold' : 'text-dark' }}" href="{{ route('orders.index') }}" data-track="nav_orders">Mis Pedidos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('profile.*') ? 'text-danger fw-semibold' : 'text-dark' }}" href="{{ route('profile.edit') }}" data-track="nav_profile">Mi Cuenta</a>
                        </li>
                        @if(auth()->user()->is_admin)
                            <li class="nav-item">
                                <a class="nav-link text-warning-emphasis fw-semibold" href="/admin" data-track="nav_filament">
                                    <i class="bi bi-bar-chart-line-fill me-1"></i>Panel Admin
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <form action="{{ route('products.index') }}" method="GET" class="d-none d-xl-flex me-3" role="search">
                    <div class="input-group input-group-sm">
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control rounded-start-pill border-end-0 ps-3" placeholder="Buscar Pokémon...">
                        <button class="btn btn-outline-secondary rounded-end-pill border-start-0 pe-3" type="submit" data-track="nav_search_btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    @auth
                        <a href="{{ route('cart.index') }}" data-track="nav_cart" class="btn btn-light border rounded-pill px-3 fw-semibold position-relative">
                            <i class="bi bi-bag-fill text-danger me-1"></i> Carrito
                            <span class="badge rounded-pill text-bg-danger ms-1">{{ $cartCount }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" data-track="nav_logout" class="btn btn-link text-secondary text-decoration-none btn-sm">Salir</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" data-track="nav_login" class="btn btn-link text-dark text-decoration-none fw-semibold">Entrar</a>
                        <a href="{{ route('register') }}" data-track="nav_register" class="btn btn-poke btn-sm px-3">Crear cuenta</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <main class="flex-grow-1 pb-5">
        @yield('content')
    </main>

    <footer class="py-4 mt-5">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-5">
                    <div class="fw-bold brand-font fs-5">Poké<span style="color: var(--poke-red);">Print</span> 3D</div>
                    <p class="text-secondary small mb-0">Figuras coleccionables de Pokémon impresas en 3D y pintadas a mano. Envíos rápidos a toda España.</p>
                </div>
                <div class="col-md-4 small text-secondary">
                    <div><strong>Admin Filament:</strong> <a href="/admin" class="text-danger">/admin</a> (<code>admin@poke3d.com</code> / <code>password</code>)</div>
                    <div><strong>Cliente Demo:</strong> <code>cliente@poke3d.com</code> / <code>password</code></div>
                </div>
                <div class="col-md-3 text-md-end small">
                    <a href="{{ route('demo.exception') }}" data-track="footer_test_exception" class="text-secondary text-decoration-underline">
                        Probar registro de errores
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/analytics-tracker.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
