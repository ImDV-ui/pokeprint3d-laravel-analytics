@extends('layouts.app')

@section('title', 'Mi Cuenta — PokéPrint 3D')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="h2 fw-bold mb-1">Mi Cuenta</h1>
            <p class="text-secondary small mb-4">Edita tus datos personales o dirección de envío cuando quieras.</p>

            @if($errors->any())
                <div class="alert alert-danger rounded-4 small">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="soft-panel p-4 p-md-5 mb-4">
                <h2 class="h5 fw-bold mb-3">Mis datos</h2>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Nombre</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control rounded-pill px-3">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-control rounded-pill px-3">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Teléfono</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control rounded-pill px-3">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Dirección</label>
                            <input type="text" name="address" value="{{ old('address', $user->address) }}" class="form-control rounded-pill px-3">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Ciudad</label>
                            <input type="text" name="city" value="{{ old('city', $user->city) }}" class="form-control rounded-pill px-3">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Código Postal</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" class="form-control rounded-pill px-3">
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Nueva contraseña (opcional)</label>
                            <input type="password" name="password" placeholder="Dejar vacío para no cambiar" class="form-control rounded-pill px-3">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Confirmar nueva contraseña</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-pill px-3">
                        </div>
                    </div>

                    <button type="submit" data-track="profile_update_btn" class="btn btn-poke">Guardar cambios</button>
                </form>
            </div>

            <div class="soft-panel p-4 border-danger-subtle bg-danger-subtle bg-opacity-10">
                <h2 class="h6 fw-bold text-danger mb-1">Borrar cuenta</h2>
                <p class="small text-secondary mb-3">Si eliminas tu cuenta, se borrarán tus datos permanentemente. Escribe tu contraseña actual para confirmar.</p>
                <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('¿Seguro que quieres borrar tu cuenta?');" class="row g-2">
                    @csrf
                    @method('DELETE')
                    <div class="col-sm-8">
                        <input type="password" name="current_password" required placeholder="Tu contraseña actual" class="form-control rounded-pill px-3">
                    </div>
                    <div class="col-sm-4">
                        <button type="submit" data-track="profile_delete_account" class="btn btn-danger rounded-pill w-100 fw-semibold">Eliminar cuenta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
