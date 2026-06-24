<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante {{ $order->order_number }} | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=13">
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
        @if ($mode === 'sale')
            <a href="{{ route('sales.index') }}" class="btn btn-outline">MIS VENTAS</a>
        @else
            <a href="{{ route('orders.purchases') }}" class="btn btn-outline">MIS COMPRAS</a>
        @endif

        <a href="{{ route('dashboard') }}" class="btn btn-outline">DASHBOARD</a>
    </div>
</header>

<main class="dashboard-page">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <section class="receipt-card">
        <div class="receipt-header">
            <div>
                <span class="eyebrow">
                    {{ $mode === 'sale' ? 'DETALLE DE VENTA' : 'COMPROBANTE DE COMPRA' }}
                </span>

                <h1>{{ $order->order_number }}</h1>

                <p>Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                <p>Estado: <strong>{{ ucfirst($order->status) }}</strong></p>
                <p>Método: <strong>Compra registrada en el sistema.</strong></p>
            </div>

            <div class="receipt-total-box">
                <span>Total</span>
                <strong>Bs. {{ number_format($order->items->sum('subtotal'), 2) }}</strong>

                <button type="button" class="print-btn" onclick="window.print()">
                    IMPRIMIR COMPROBANTE
                </button>
            </div>
        </div>

        <div class="receipt-user-grid">
            <div>
                <h2>Comprador</h2>
                <p>{{ $order->buyer->name ?? 'Usuario eliminado' }}</p>
                <p>{{ $order->buyer->email ?? 'Correo no disponible' }}</p>
            </div>

            <div>
                <h2>Detalle del registro</h2>
                <p>Subtotal general: Bs. {{ number_format($order->subtotal, 2) }}</p>
                <p>Comisión total plataforma: Bs. {{ number_format($order->commission_total, 2) }}</p>
            </div>
        </div>

        <div class="receipt-items">
            <h2>Productos</h2>

            @foreach ($order->items as $item)
                <article class="receipt-item">
                    <div>
                        <strong>{{ $item->product_name }}</strong>
                        <p>Vendedor: {{ $item->seller->store_name ?? $item->seller->name ?? 'Vendedor eliminado' }}</p>
                    </div>

                    <div>
                        <p>Precio: Bs. {{ number_format($item->unit_price, 2) }}</p>
                        <p>Cantidad: {{ $item->quantity }}</p>
                    </div>

                    <div>
                        <p>Subtotal</p>
                        <strong>Bs. {{ number_format($item->subtotal, 2) }}</strong>
                    </div>

                    <div>
                        <p>Comisión 5%</p>
                        <strong>
                            Bs.
                            {{ number_format($item->commission->amount ?? ($item->subtotal * 0.05), 2) }}
                        </strong>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="receipt-footer">
            <p>
                Este comprobante fue generado por MarketPlacePro como respaldo de la compra registrada.
                Conserva el detalle de productos, cantidades, vendedor, comprador y comisión correspondiente.
            </p>
        </div>
    </section>
</main>

</body>
</html>