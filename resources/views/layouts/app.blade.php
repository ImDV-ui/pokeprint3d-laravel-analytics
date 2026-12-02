<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="analytics-endpoint" content="{{ route('analytics.track') }}">
    @stack('meta')
    <title>@yield('title', 'PolyForge 3D — Figuras Coleccionables en Resina 8K')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        forge: {
                            950: '#050811',
                            900: '#0b1120',
                            800: '#131c31',
                            700: '#1e293b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #050811; color: #f1f5f9; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-forge-950 text-slate-100 antialiased selection:bg-cyan-500/30 selection:text-cyan-200">
    @php
        $cartCount = 0;
        if (auth()->check()) {
            $activeCart = auth()->user()->activeCart()->with('items')->first();
            $cartCount = $activeCart ? $activeCart->total_items : 0;
        }
    @endphp

    <header class="sticky top-0 z-40 border-b border-slate-800/80 bg-forge-950/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" data-track="nav_logo" class="flex items-center gap-2.5 group">
                <span class="w-9 h-9 rounded-lg bg-gradient-to-br from-cyan-400 to-indigo-600 flex items-center justify-center font-black text-slate-950 shadow-lg shadow-cyan-500/20 group-hover:scale-105 transition">
                    3D
                </span>
                <div>
                    <span class="font-bold text-lg tracking-tight text-white">PolyForge<span class="text-cyan-400">3D</span></span>
                    <span class="hidden sm:block text-[10px] uppercase tracking-widest text-slate-400 -mt-1">Resin Collectibles</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('home') }}" data-track="nav_home" class="{{ request()->routeIs('home') ? 'text-cyan-400' : 'text-slate-300 hover:text-white' }} transition">Inicio</a>
                <a href="{{ route('products.index') }}" data-track="nav_catalog" class="{{ request()->routeIs('products.*') ? 'text-cyan-400' : 'text-slate-300 hover:text-white' }} transition">Catálogo 3D</a>
                @auth
                    <a href="{{ route('orders.index') }}" data-track="nav_orders" class="{{ request()->routeIs('orders.*') ? 'text-cyan-400' : 'text-slate-300 hover:text-white' }} transition">Mis Pedidos</a>
                    <a href="{{ route('profile.edit') }}" data-track="nav_profile" class="{{ request()->routeIs('profile.*') ? 'text-cyan-400' : 'text-slate-300 hover:text-white' }} transition">Mi Cuenta</a>
                    @if(auth()->user()->is_admin)
                        <a href="/admin" data-track="nav_filament" class="px-3 py-1 rounded-full bg-amber-500/15 text-amber-300 border border-amber-500/30 hover:bg-amber-500/25 transition">
                            Panel Filament
                        </a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('cart.index') }}" data-track="nav_cart" class="relative inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-forge-800 hover:bg-slate-800 border border-slate-700/80 text-sm font-medium transition">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span class="hidden sm:inline">Carrito</span>
                        <span class="px-1.5 py-0.5 text-xs font-bold rounded-full bg-cyan-500 text-slate-950">{{ $cartCount }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" data-track="nav_logout" class="px-3 py-2 rounded-lg text-xs font-medium text-slate-400 hover:text-white hover:bg-slate-800 transition">
                            Salir
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" data-track="nav_login" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800 transition">Entrar</a>
                    <a href="{{ route('register') }}" data-track="nav_register" class="px-4 py-2 rounded-lg text-sm font-semibold bg-cyan-500 hover:bg-cyan-400 text-slate-950 transition shadow-lg shadow-cyan-500/20">Crear cuenta</a>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300 flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-800/80 bg-forge-900/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <div class="font-bold text-white text-base mb-2">PolyForge<span class="text-cyan-400">3D</span></div>
                <p class="text-slate-400 leading-relaxed">Tienda de figuras coleccionables impresas en resina 8K y PLA+ de precisión, con analítica completa del embudo de compra y panel Filament.</p>
            </div>
            <div>
                <div class="font-semibold text-white mb-2">Acceso Demo & Admin</div>
                <ul class="space-y-1 text-slate-400 text-xs">
                    <li>Admin Filament (<a href="/admin" class="text-cyan-400 hover:underline">/admin</a>): <code class="text-slate-200">admin@polyforge3d.com</code> / <code class="text-slate-200">password</code></li>
                    <li>Cliente Demo: <code class="text-slate-200">cliente@polyforge3d.com</code> / <code class="text-slate-200">password</code></li>
                </ul>
            </div>
            <div>
                <div class="font-semibold text-white mb-2">Telemetría & Errores</div>
                <p class="text-slate-400 text-xs mb-2">Cada clic, búsqueda, scroll, vista de producto, carrito y compra se registra en el modelo <code class="text-cyan-300">Analytic</code>.</p>
                <a href="{{ route('demo.exception') }}" data-track="footer_test_exception" class="inline-flex items-center gap-1.5 text-xs text-amber-400 hover:text-amber-300 underline">
                    Simular excepción (probar registro en modelo Exception)
                </a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/analytics-tracker.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
