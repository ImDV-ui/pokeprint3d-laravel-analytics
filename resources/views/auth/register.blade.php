@extends('layouts.app')

@section('title', 'Crear cuenta — PokéPrint 3D')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="soft-panel p-4 p-md-5 shadow-sm">
                <h1 class="h3 fw-bold mb-1">Crear cuenta</h1>
                <p class="text-secondary small mb-4">Regístrate en segundos para comprar tus figuras 3D de Pokémon.</p>

                @if($errors->any())
                    <div class="alert alert-danger rounded-4 small">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nombre completo *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="form-control rounded-pill px-3">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="form-control rounded-pill px-3">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Teléfono</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+34 600 000 000" class="form-control rounded-pill px-3">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Dirección</label>
                        <input type="text" name="address" value="{{ old('address') }}" placeholder="Calle, número, piso..." class="form-control rounded-pill px-3">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Ciudad</label>
                            <input type="text" name="city" value="{{ old('city') }}" class="form-control rounded-pill px-3">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Código Postal</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="form-control rounded-pill px-3">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Contraseña *</label>
                            <input type="password" name="password" required class="form-control rounded-pill px-3">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Repetir contraseña *</label>
                            <input type="password" name="password_confirmation" required class="form-control rounded-pill px-3">
                        </div>
                    </div>

                    <button type="submit" data-track="register_submit" class="btn btn-poke w-100">Crear mi cuenta</button>
                </form>

                <hr class="my-4">
                <p class="text-center small text-secondary mb-0">
                    ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-danger fw-semibold text-decoration-none">Inicia sesión</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
