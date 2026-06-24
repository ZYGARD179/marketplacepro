<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis compras | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=9">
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
    </div>
</header>

<main class="dashboard-page">
    <section class="page-title-row">
        <div>
            <span class="eyebrow">HISTORIAL</span>
            <h1>Mis compras</h1>
            <p>Consulta las compras realizadas desde tu cuenta.</p>
        </div>
    </section>

    @if ($orders->count() > 0)
        <section class="orders-list">
            @foreach ($orders as $order)
                <article class="order-card">
                    <div>
                        <span class="eyebrow">{{ $order->order_number }}</span>
                        <h2>Compra completada</h2>
                        <p>{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <div class="order-card-info">
                        <p>Productos: <strong>{{ $order->items->count() }}</strong></p>
                        <p>Total: <strong>Bs. {{ number_format($order->total, 2) }}</strong></p>
                        <p>Estado: <strong>{{ ucfirst($order->status) }}</strong></p>
                    </div>

                    <a href="{{ route('orders.show', $order) }}" class="btn btn-dark">
                        VER COMPROBANTE
                    </a>
                </article>
            @endforeach
        </section>

        <div class="pagination-box">
            {{ $orders->links() }}
        </div>
    @else
        <section class="empty-state">
            <span class="eyebrow">SIN COMPRAS</span>
            <h2>Aún no realizaste compras</h2>
            <p>Explora el catálogo y confirma una compra para verla aquí.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-dark">VER CATÁLOGO</a>
        </section>
    @endif
</main>

</body>
</html>