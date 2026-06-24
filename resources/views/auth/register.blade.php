<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=1">
</head>
<body>

@php
    $tipoActual = old('role', $tipo ?? 'comprador');
    $planActual = old('plan', $plan ?? 'freemium');
@endphp

<main class="auth-page">
    <section class="auth-card auth-card-wide">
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

        <h1>Crear cuenta</h1>
        <p class="auth-subtitle">
            Elige el tipo de cuenta para iniciar en el marketplace.
        </p>

        <div class="register-tabs">
            <a
                href="{{ route('register') }}?tipo=comprador"
                class="{{ $tipoActual === 'comprador' ? 'active' : '' }}"
            >
                COMPRADOR
            </a>

            <a
                href="{{ route('register') }}?tipo=vendedor"
                class="{{ $tipoActual === 'vendedor' ? 'active' : '' }}"
            >
                VENDEDOR
            </a>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="auth-form">
            @csrf

            <input type="hidden" name="role" value="{{ $tipoActual }}">
            <input type="hidden" name="plan" value="{{ $planActual }}">

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nombre completo</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Ej. Leonardo Albornos"
                        required
                    >
                    @error('name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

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
                        placeholder="Mínimo 6 caracteres"
                        required
                    >
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Repite tu contraseña"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="city">Ciudad</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="{{ old('city') }}"
                        placeholder="Ej. Santa Cruz"
                        required
                    >
                    @error('city')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                @if ($tipoActual === 'vendedor')
                    <div class="form-group">
                        <label for="store_name">Nombre de tienda o negocio</label>
                        <input
                            type="text"
                            id="store_name"
                            name="store_name"
                            value="{{ old('store_name') }}"
                            placeholder="Ej. Tienda Leo"
                            required
                        >
                        @error('store_name')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="main_category">Categoría principal</label>
                        <select id="main_category" name="main_category" required>
                            <option value="">Selecciona una categoría</option>
                            <option value="Tecnología" {{ old('main_category') === 'Tecnología' ? 'selected' : '' }}>Tecnología</option>
                            <option value="Moda" {{ old('main_category') === 'Moda' ? 'selected' : '' }}>Moda</option>
                            <option value="Hogar" {{ old('main_category') === 'Hogar' ? 'selected' : '' }}>Hogar</option>
                            <option value="Deportes" {{ old('main_category') === 'Deportes' ? 'selected' : '' }}>Deportes</option>
                            <option value="Libros" {{ old('main_category') === 'Libros' ? 'selected' : '' }}>Libros</option>
                            <option value="Accesorios" {{ old('main_category') === 'Accesorios' ? 'selected' : '' }}>Accesorios</option>
                        </select>
                        @error('main_category')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">Teléfono de contacto</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Ej. 70000000"
                            required
                        >
                        @error('phone')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label for="store_description">Descripción breve de la tienda</label>
                        <textarea
                            id="store_description"
                            name="store_description"
                            placeholder="Describe brevemente qué productos venderás"
                        >{{ old('store_description') }}</textarea>
                        @error('store_description')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                @else
                    <div class="form-group">
                        <label for="interest">Categoría de interés</label>
                        <select id="interest" name="interest">
                            <option value="">Selecciona una categoría</option>
                            <option value="Tecnología">Tecnología</option>
                            <option value="Moda">Moda</option>
                            <option value="Hogar">Hogar</option>
                            <option value="Deportes">Deportes</option>
                            <option value="Libros">Libros</option>
                            <option value="Accesorios">Accesorios</option>
                        </select>
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-dark">
                {{ $tipoActual === 'vendedor' ? 'REGISTRARME COMO VENDEDOR' : 'REGISTRARME COMO COMPRADOR' }}
            </button>
        </form>

        <p class="auth-link">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}">Inicia sesión</a>
        </p>
    </section>

    <section class="auth-info">
        <span>
            {{ $tipoActual === 'vendedor' ? 'CUENTA VENDEDOR' : 'CUENTA COMPRADOR' }}
        </span>

        <h2>
            {{ $tipoActual === 'vendedor'
                ? 'Publica productos y administra tus ventas.'
                : 'Explora productos y guarda tus compras.' }}
        </h2>

        <p>
            {{ $tipoActual === 'vendedor'
                ? 'Los vendedores tendrán acceso a gestión de productos, ventas, stock y comprobantes.'
                : 'Los compradores podrán explorar el catálogo, usar el carrito y consultar su historial.' }}
        </p>
    </section>
</main>

</body>
</html>