<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=1">
</head>
<body>

<main class="auth-page">
    <section class="auth-card">
        <div class="auth-brand">
            <a href="{{ route('landing') }}" class="brand">
                <span class="brand-icon">
                    <svg viewBox="0 0 48 48">
                        <path d="M8 7h19.8c1.1 0 2.2.4 3 1.2l10 10c1.6 1.6 1.6 4.1 0 5.7L24.1 40.6c-1.6 1.6-4.1 1.6-5.7 0L5.8 28c-.8-.8-1.2-1.9-1.2-3V10.4C4.6 8.5 6.1 7 8 7Z"/>
                        <circle cx="16" cy="18" r="3.2"/>
                    </svg>
                </span>
                MarketPlacePro
            </a>
        </div>

        <h1>Iniciar sesión</h1>
        <p class="auth-subtitle">
            Accede a tu cuenta para administrar compras, ventas y productos.
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="ejemplo@gmail.com"
                    required
                >
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Tu contraseña"
                    required
                >
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <label class="checkbox-line">
                <input type="checkbox" name="remember">
                <span>Recordar sesión</span>
            </label>

            <button type="submit" class="btn btn-dark">
                INICIAR SESIÓN
            </button>
        </form>

        <p class="auth-link">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}">Regístrate aquí</a>
        </p>
    </section>

    <section class="auth-info">
        <span>ACCESO AL SISTEMA</span>
        <h2>Tu panel para comprar, vender y organizar productos.</h2>
        <p>
            Desde el dashboard podrás acceder al catálogo, productos, compras,
            ventas y comprobantes del sistema.
        </p>
    </section>
</main>

</body>
</html>