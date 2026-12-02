@extends('layouts.app')

@section('title', 'Crear Cuenta — PolyForge 3D')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="rounded-2xl border border-slate-800 bg-forge-900 p-8 shadow-xl">
        <h1 class="text-2xl font-black text-white mb-1">Crear cuenta</h1>
        <p class="text-sm text-slate-400 mb-6">Únete a PolyForge 3D para guardar tu carrito y seguir tus impresiones.</p>

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 p-3.5 text-xs text-rose-300 space-y-1">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Nombre completo *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Teléfono</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+34 600 000 000"
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Dirección de envío</label>
                <input type="text" name="address" value="{{ old('address') }}" placeholder="Calle, número, piso..."
                       class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Ciudad</label>
                    <input type="text" name="city" value="{{ old('city') }}"
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Código Postal</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Contraseña *</label>
                    <input type="password" name="password" required
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Confirmar *</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <button type="submit" data-track="register_submit" class="w-full py-3 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-sm transition mt-2">
                Crear mi cuenta
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-800 text-center text-xs text-slate-400">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-cyan-400 hover:underline font-semibold">Inicia sesión</a>
        </div>
    </div>
</div>
@endsection
