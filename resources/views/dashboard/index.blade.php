<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=10">
</head>
<body>

<header class="dashboard-header">
    <a href="{{ route('landing') }}" class="brand">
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

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline">CERRAR SESIÓN</button>
        </form>
    </div>
</header>

<main class="dashboard-page">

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

    <section class="dashboard-hero-panel">
        <div>
            <span class="eyebrow">PANEL PRINCIPAL</span>

            <h1>Hola, {{ $user->name }}</h1>

            <p>
                Gestiona tus compras, productos, ventas y actividad dentro de MarketPlacePro.
            </p>
        </div>

        <div class="dashboard-user-box">
            <span>Rol</span>
            <strong>{{ ucfirst($user->role) }}</strong>

            @if ($user->role === 'admin')
            <article class="dashboard-card admin-card">
            <span>06</span>
            <h2>Administración</h2>
            <p>
                Usuarios: {{ $adminStats['users_count'] }},
                productos: {{ $adminStats['products_count'] }},
                órdenes: {{ $adminStats['orders_count'] }}.
            </p>
            <a href="{{ route('admin.index') }}">Abrir panel admin</a>
            </article>
        @endif
        </div>
    </section>

    <section class="dashboard-stats-grid">
        <article class="stat-card">
            <span>Carrito</span>
            <strong>{{ $cartUnits }}</strong>
            <p>Unidades agregadas</p>
        </article>

        <article class="stat-card">
            <span>Compras</span>
            <strong>{{ $purchasesCount }}</strong>
            <p>Total: Bs. {{ number_format($purchasesTotal, 2) }}</p>
        </article>

        @if (in_array($user->role, ['vendedor', 'admin']))
            <article class="stat-card">
                <span>Productos</span>
                <strong>{{ $sellerStats['products_count'] }}</strong>
                <p>{{ $sellerStats['active_products'] }} activos</p>
            </article>

            <article class="stat-card">
                <span>Ventas</span>
                <strong>{{ $sellerStats['sales_count'] }}</strong>
                <p>Bs. {{ number_format($sellerStats['sales_total'], 2) }}</p>
            </article>
        @endif

        @if ($user->role === 'admin')
            <article class="stat-card">
                <span>Usuarios</span>
                <strong>{{ $adminStats['users_count'] }}</strong>
                <p>Registrados en el sistema</p>
            </article>

            <article class="stat-card">
                <span>Comisiones</span>
                <strong>Bs. {{ number_format($adminStats['commission_total'], 2) }}</strong>
                <p>Total acumulado</p>
            </article>
        @endif
    </section>

    <section class="page-title-row dashboard-section-title">
        <div>
            <span class="eyebrow">ACCESOS</span>
            <h1>Módulos disponibles</h1>
            <p>Estos módulos se habilitan según el tipo de cuenta del usuario.</p>
        </div>
    </section>

    <section class="dashboard-grid">
        <article class="dashboard-card">
            <span>01</span>
            <h2>Catálogo</h2>
            <p>Explora productos publicados por vendedores registrados.</p>
            <a href="{{ route('catalog.index') }}">Ver catálogo</a>
        </article>

        <article class="dashboard-card">
            <span>02</span>
            <h2>Mi carrito</h2>
            <p>Revisa productos agregados antes de confirmar una compra.</p>
            <a href="{{ route('cart.index') }}">Ver carrito</a>
        </article>

        <article class="dashboard-card">
            <span>03</span>
            <h2>Mis compras</h2>
            <p>Consulta tus compras registradas y sus comprobantes.</p>
            <a href="{{ route('orders.purchases') }}">Ver compras</a>
        </article>

        @if (in_array($user->role, ['vendedor', 'admin']))
            <article class="dashboard-card seller-card">
                <span>04</span>
                <h2>Mis productos</h2>
                <p>Publica, edita y administra los productos de tu tienda.</p>
                <a href="{{ route('products.index') }}">Administrar productos</a>
            </article>

            <article class="dashboard-card seller-card">
                <span>05</span>
                <h2>Mis ventas</h2>
                <p>Consulta ventas realizadas, detalle de productos y comisiones.</p>
                <a href="{{ route('sales.index') }}">Ver ventas</a>
            </article>
        @endif

        @if ($user->role === 'admin')
            <article class="dashboard-card admin-card">
                <span>06</span>
                <h2>Resumen general</h2>
                <p>
                    Usuarios: {{ $adminStats['users_count'] }},
                    productos: {{ $adminStats['products_count'] }},
                    órdenes: {{ $adminStats['orders_count'] }}.
                </p>
                <a href="#">Panel administrativo pendiente</a>
            </article>
        @endif

        <article class="dashboard-card">
            <span>06</span>
            <h2>Mi perfil</h2>
            <p>Actualiza tus datos personales y la información de tu cuenta.</p>
            <a href="{{ route('profile.edit') }}">Editar perfil</a>
        </article>
    </section>
</main>

</body>
</html>