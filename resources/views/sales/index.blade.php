<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis ventas | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=9">
</head>
<body>

<header class="dashboard-header">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-icon">
            <svg viewBox="0 0 48 48">
                <path d="M8 7h19.8c1.1 0 2.2.4 3 1.2l10 10c1.6 1.6 4.1 0 5.7L24.1 40.6c-1.6 1.6-4.1 1.6-5.7 0L5.8 28c-.8-.8-1.2-1.9-1.2-3V10.4C4.6 8.5 6.1 7 8 7Z"/>
                <circle cx="16" cy="18" r="3.2"/>
            </svg>
        </span>
        MarketPlacePro
    </a>

    <div class="header-actions">
        <a href="{{ route('products.index') }}" class="btn btn-outline">MIS PRODUCTOS</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline">DASHBOARD</a>
    </div>
</header>

<main class="dashboard-page">
    <section class="page-title-row">
        <div>
            <span class="eyebrow">VENTAS</span>
            <h1>Mis ventas</h1>
            <p>Consulta las ventas generadas por tus productos.</p>
        </div>
    </section>

    @if ($orders->count() > 0)
        <section class="orders-list">
            @foreach ($orders as $order)
                @php
                    $sellerTotal = $order->items->sum('subtotal');
                    $sellerCommission = $order->items->sum(function ($item) {
                        return $item->commission->amount ?? 0;
                    });
                @endphp

                <article class="order-card">
                    <div>
                        <span class="eyebrow">{{ $order->order_number }}</span>
                        <h2>Venta registrada</h2>
                        <p>{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <div class="order-card-info">
                        <p>Comprador: <strong>{{ $order->buyer->name ?? 'Usuario eliminado' }}</strong></p>
                        <p>Total vendido: <strong>Bs. {{ number_format($sellerTotal, 2) }}</strong></p>
                        <p>Comisión 5%: <strong>Bs. {{ number_format($sellerCommission, 2) }}</strong></p>
                    </div>

                    <a href="{{ route('sales.show', $order) }}" class="btn btn-dark">
                        VER DETALLE
                    </a>
                </article>
            @endforeach
        </section>

        <div class="pagination-box">
            {{ $orders->links() }}
        </div>
    @else
        <section class="empty-state">
            <span class="eyebrow">SIN VENTAS</span>
            <h2>Aún no tienes ventas registradas</h2>
            <p>Cuando un comprador confirme productos tuyos, aparecerán en este historial.</p>
            <a href="{{ route('products.index') }}" class="btn btn-dark">VER PRODUCTOS</a>
        </section>
    @endif
</main>

</body>
</html>