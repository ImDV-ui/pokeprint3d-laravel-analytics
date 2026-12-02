@extends('layouts.app')

@section('title', 'Iniciar sesión — PokéPrint 3D')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="soft-panel p-4 p-md-5 shadow-sm">
                <h1 class="h3 fw-bold mb-1">Iniciar sesión</h1>
                <p class="text-secondary small mb-4">Entra para ver tu carrito y el estado de tus pedidos.</p>

                @if($errors->any())
                    <div class="alert alert-danger rounded-4 small">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Correo electrónico</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control rounded-pill px-3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Contraseña</label>
                        <input type="password" name="password" required class="form-control rounded-pill px-3">
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberCheck">
                        <label class="form-check-label small text-secondary" for="rememberCheck">Recordar mi sesión</label>
                    </div>
                    <button type="submit" data-track="login_submit" class="btn btn-poke w-100">Entrar</button>
                </form>

                <hr class="my-4">
                <p class="text-center small text-secondary mb-3">
                    ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-danger fw-semibold text-decoration-none">Regístrate gratis</a>
                </p>

                <div class="bg-light border rounded-4 p-3 small text-secondary">
                    <div class="fw-semibold text-dark mb-1">Cuentas demo:</div>
                    <div>Cliente: <code>cliente@polyforge3d.com</code> / <code>password</code></div>
                    <div>Admin: <code>admin@polyforge3d.com</code> / <code>password</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
