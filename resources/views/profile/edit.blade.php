<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi perfil | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=11">
</head>
<body>

<header class="dashboard-header">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-icon">
            <svg viewBox="0 0 48 48">
                <path d="M8 7h19.8c1.1 0 2.2.4 3 1.2l10 10c1.6 1.6 1.6 4.1 0 5.7L24.1 40.6c-1.6 1.6-4.1 1.6-5.7 0L5.8 28c-.8-.8-1.2-1.9-1.2-3V10.4C4.6 8.5 6.1 7 8 7Z"/>
                <circle cx="16" cy="18" r="3.2"/>
            </svg>
        </span>
        MarketPlacePro
    </a>

    <div class="header-actions">
        <a href="{{ route('catalog.index') }}" class="btn btn-outline">CATÁLOGO</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline">DASHBOARD</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline">CERRAR SESIÓN</button>
        </form>
    </div>
</header>

<main class="dashboard-page">
    <section class="page-title-row">
        <div>
            <span class="eyebrow">PERFIL</span>
            <h1>Mi perfil</h1>
            <p>Actualiza tus datos personales y la información de tu tienda.</p>
        </div>
    </section>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <section class="profile-layout">
        <aside class="profile-summary">
            <span class="eyebrow">CUENTA</span>
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>

            <div class="profile-summary-row">
                <span>Rol</span>
                <strong>{{ ucfirst($user->role) }}</strong>
            </div>

            <div class="profile-summary-row">
                <span>Ciudad</span>
                <strong>{{ $user->city ?? 'No registrada' }}</strong>
            </div>

            @if (in_array($user->role, ['vendedor', 'admin']))
                <div class="profile-summary-row">
                    <span>Tienda</span>
                    <strong>{{ $user->store_name ?? 'Sin nombre' }}</strong>
                </div>

                <div class="profile-summary-row">
                    <span>Plan</span>
                    <strong>{{ ucfirst($user->plan ?? 'freemium') }}</strong>
                </div>
            @endif
        </aside>

        <form method="POST" action="{{ route('profile.update') }}" class="internal-form profile-form">
            @csrf
            @method('PUT')

            <h2>Datos personales</h2>

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nombre completo</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="city">Ciudad</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="{{ old('city', $user->city) }}"
                        placeholder="Ej. Santa Cruz"
                    >
                </div>
            </div>

            @if (in_array($user->role, ['vendedor', 'admin']))
                <div class="form-separator"></div>

                <h2>Datos de la tienda</h2>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="store_name">Nombre de la tienda</label>
                        <input
                            type="text"
                            id="store_name"
                            name="store_name"
                            value="{{ old('store_name', $user->store_name) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="main_category">Categoría principal</label>
                        <select id="main_category" name="main_category" required>
                            @php
                                $selectedCategory = old('main_category', $user->main_category);
                                $categories = [
                                    'Tecnología',
                                    'Moda',
                                    'Hogar',
                                    'Deportes',
                                    'Libros',
                                    'Accesorios',
                                    'Otros',
                                ];
                            @endphp

                            <option value="">Selecciona una categoría</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category }}" {{ $selectedCategory === $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="phone">Teléfono</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $user->phone) }}"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="store_description">Descripción de la tienda</label>
                    <textarea
                        id="store_description"
                        name="store_description"
                        rows="5"
                        placeholder="Describe brevemente tu tienda"
                    >{{ old('store_description', $user->store_description) }}</textarea>
                </div>
            @endif

            <div class="form-actions">
                <a href="{{ route('dashboard') }}" class="btn btn-outline">CANCELAR</a>
                <button type="submit" class="btn btn-dark">GUARDAR CAMBIOS</button>
            </div>
        </form>
    </section>
</main>

</body>
</html>