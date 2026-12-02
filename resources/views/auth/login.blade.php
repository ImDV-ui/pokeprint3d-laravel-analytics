@extends('layouts.app')

@section('title', 'Iniciar Sesión — PolyForge 3D')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="rounded-2xl border border-slate-800 bg-forge-900 p-8 shadow-xl">
        <h1 class="text-2xl font-black text-white mb-1">Iniciar sesión</h1>
        <p class="text-sm text-slate-400 mb-6">Accede a tu carrito, pedidos 3D y perfil de coleccionista.</p>

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 p-3.5 text-xs text-rose-300 space-y-1">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Contraseña</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-300">
                <input type="checkbox" name="remember" class="rounded border-slate-700 bg-forge-950 text-cyan-500">
                Recordar mi sesión
            </label>
            <button type="submit" data-track="login_submit" class="w-full py-3 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-sm transition">
                Entrar
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-800 text-center text-xs text-slate-400">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="text-cyan-400 hover:underline font-semibold">Regístrate aquí</a>
        </div>

        <div class="mt-4 rounded-xl bg-forge-950 border border-slate-800 p-3 text-[11px] text-slate-400 space-y-1">
            <div class="font-semibold text-slate-300">Cuentas de prueba:</div>
            <div>Cliente: <code class="text-cyan-300">cliente@polyforge3d.com</code> / <code class="text-cyan-300">password</code></div>
            <div>Admin: <code class="text-amber-300">admin@polyforge3d.com</code> / <code class="text-amber-300">password</code></div>
        </div>
    </div>
</div>
@endsection
