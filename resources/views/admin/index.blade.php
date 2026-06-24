<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=12">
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
    <section class="dashboard-hero-panel">
        <div>
            <span class="eyebrow">ADMINISTRACIÓN</span>
            <h1>Panel general</h1>
            <p>
                Vista administrativa para revisar usuarios, productos, órdenes,
                ventas y comisiones registradas en MarketPlacePro.
            </p>
        </div>

        <div class="dashboard-user-box">
            <span>Acceso</span>
            <strong>Admin</strong>
            <p>Control general del sistema</p>
        </div>
    </section>

    <section class="dashboard-stats-grid">
        <article class="stat-card">
            <span>Usuarios</span>
            <strong>{{ $stats['users_count'] }}</strong>
            <p>Total registrados</p>
        </article>

        <article class="stat-card">
            <span>Compradores</span>
            <strong>{{ $stats['buyers_count'] }}</strong>
            <p>Cuentas de compra</p>
        </article>

        <article class="stat-card">
            <span>Vendedores</span>
            <strong>{{ $stats['sellers_count'] }}</strong>
            <p>Cuentas de venta</p>
        </article>

        <article class="stat-card">
            <span>Productos</span>
            <strong>{{ $stats['products_count'] }}</strong>
            <p>{{ $stats['active_products'] }} activos</p>
        </article>

        <article class="stat-card">
            <span>Órdenes</span>
            <strong>{{ $stats['orders_count'] }}</strong>
            <p>Compras registradas</p>
        </article>

        <article class="stat-card">
            <span>Ventas</span>
            <strong>Bs. {{ number_format($stats['sales_total'], 2) }}</strong>
            <p>Total vendido</p>
        </article>

        <article class="stat-card">
            <span>Comisiones</span>
            <strong>Bs. {{ number_format($stats['commission_total'], 2) }}</strong>
            <p>Comisión acumulada</p>
        </article>
    </section>

    <section class="admin-grid">
        <article class="admin-panel">
            <div class="admin-panel-header">
                <div>
                    <span class="eyebrow">USUARIOS</span>
                    <h2>Últimos usuarios</h2>
                </div>
            </div>

            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Ciudad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ ucfirst($user->role) }}</td>
                                <td>{{ $user->city ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>

        <article class="admin-panel">
            <div class="admin-panel-header">
                <div>
                    <span class="eyebrow">PRODUCTOS</span>
                    <h2>Últimos productos</h2>
                </div>
            </div>

            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Vendedor</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? '-' }}</td>
                                <td>{{ $product->user->store_name ?? $product->user->name ?? '-' }}</td>
                                <td>{{ ucfirst($product->status) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>

        <article class="admin-panel">
            <div class="admin-panel-header">
                <div>
                    <span class="eyebrow">ÓRDENES</span>
                    <h2>Últimas órdenes</h2>
                </div>
            </div>

            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Comprador</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestOrders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->buyer->name ?? 'Usuario eliminado' }}</td>
                                <td>Bs. {{ number_format($order->total, 2) }}</td>
                                <td>{{ ucfirst($order->status) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>

        <article class="admin-panel">
            <div class="admin-panel-header">
                <div>
                    <span class="eyebrow">COMISIONES</span>
                    <h2>Últimas comisiones</h2>
                </div>
            </div>

            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Orden</th>
                            <th>Vendedor</th>
                            <th>Producto</th>
                            <th>Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestCommissions as $commission)
                            <tr>
                                <td>{{ $commission->order->order_number ?? '-' }}</td>
                                <td>{{ $commission->seller->store_name ?? $commission->seller->name ?? '-' }}</td>
                                <td>{{ $commission->product->name ?? '-' }}</td>
                                <td>Bs. {{ number_format($commission->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>
    </section>
</main>

</body>
</html>