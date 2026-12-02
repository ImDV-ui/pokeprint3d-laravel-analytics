@extends('layouts.app')

@section('title', 'Mi Cuenta — PolyForge 3D')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div>
        <h1 class="text-3xl font-black text-white">Mi Cuenta</h1>
        <p class="text-sm text-slate-400 mt-1">Actualiza tus datos personales, dirección de envío o gestiona tu cuenta.</p>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-xs text-rose-300 space-y-1">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Update Profile Form -->
    <div class="rounded-2xl border border-slate-800 bg-forge-900 p-6 sm:p-8">
        <h2 class="text-lg font-bold text-white mb-5">Datos personales y envío</h2>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Nombre</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Teléfono</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Dirección</label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}"
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Ciudad</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}"
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Código Postal</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}"
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Nueva contraseña (opcional)</label>
                    <input type="password" name="password" placeholder="Dejar vacío para no cambiar"
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Confirmar nueva contraseña</label>
                    <input type="password" name="password_confirmation"
                           class="w-full rounded-xl bg-forge-950 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" data-track="profile_update_btn" class="px-6 py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-sm transition">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

    <!-- Delete Account Zone -->
    <div class="rounded-2xl border border-rose-500/30 bg-rose-950/20 p-6 sm:p-8">
        <h2 class="text-lg font-bold text-rose-400 mb-2">Zona peligrosa: Borrar cuenta</h2>
        <p class="text-xs text-slate-300 mb-5">Esta acción eliminará permanentemente tu cuenta y tus carritos activos. Introduce tu contraseña actual para confirmar.</p>

        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('¿Seguro que quieres borrar tu cuenta permanentemente?');" class="flex flex-col sm:flex-row gap-3">
            @csrf
            @method('DELETE')
            <input type="password" name="current_password" required placeholder="Tu contraseña actual"
                   class="flex-1 rounded-xl bg-forge-950 border border-rose-500/40 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-rose-400">
            <button type="submit" data-track="profile_delete_account" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-sm transition">
                Eliminar mi cuenta
            </button>
        </form>
    </div>
</div>
@endsection
