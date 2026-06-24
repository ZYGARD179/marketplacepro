<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi carrito | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=8">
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
            <span class="eyebrow">CARRITO</span>
            <h1>Mi carrito</h1>
            <p>Revisa los productos antes de confirmar la compra.</p>
        </div>

        @if ($cartItems->count() > 0)
            <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('¿Seguro que deseas vaciar el carrito?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline">VACIAR CARRITO</button>
            </form>
        @endif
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

    @if ($cartItems->count() > 0)
        <section class="cart-layout">
            <div class="cart-items-list">
                @foreach ($cartItems as $item)
                    @php
                        $product = $item->product;
                        $imagePath = $product->image ? public_path('uploads/products/' . $product->image) : null;
                        $itemSubtotal = $product->price * $item->quantity;
                    @endphp

                    <article class="cart-item-card">
                        <div class="cart-item-image">
                            @if ($product->image && file_exists($imagePath))
                                <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="seller-product-placeholder">Sin imagen</div>
                            @endif
                        </div>

                        <div class="cart-item-info">
                            <span class="product-category">{{ $product->category->name }}</span>
                            <h2>{{ $product->name }}</h2>

                            <p>
                                Vendido por:
                                <strong>{{ $product->user->store_name ?? $product->user->name }}</strong>
                            </p>

                            <p>Precio unitario: <strong>Bs. {{ number_format($product->price, 2) }}</strong></p>
                            <p>Stock disponible: {{ $product->stock }}</p>

                            <div class="cart-item-actions">
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="cart-update-form">
                                    @csrf
                                    @method('PATCH')

                                    <label for="quantity-{{ $item->id }}">Cantidad</label>
                                    <input
                                        type="number"
                                        id="quantity-{{ $item->id }}"
                                        name="quantity"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        value="{{ $item->quantity }}"
                                        required
                                    >

                                    <button type="submit">Actualizar</button>
                                </form>

                                <form method="POST" action="{{ route('cart.destroy', $item) }}" onsubmit="return confirm('¿Eliminar este producto del carrito?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="danger-link">Eliminar</button>
                                </form>
                            </div>
                        </div>

                        <div class="cart-item-subtotal">
                            <span>Subtotal</span>
                            <strong>Bs. {{ number_format($itemSubtotal, 2) }}</strong>
                        </div>
                    </article>
                @endforeach
            </div>

            <aside class="cart-summary">
                <h2>Resumen</h2>

                <div class="summary-row">
                    <span>Productos</span>
                    <strong>{{ $cartItems->count() }}</strong>
                </div>

                <div class="summary-row">
                    <span>Total de unidades</span>
                    <strong>{{ $cartItems->sum('quantity') }}</strong>
                </div>

                <div class="summary-row total">
                    <span>Total</span>
                    <strong>Bs. {{ number_format($subtotal, 2) }}</strong>
                </div>

                <form method="POST" action="{{ route('checkout.store') }}" onsubmit="return confirm('¿Confirmar compra? Se descontará el stock de los productos.');">
    @csrf
    <button type="submit" class="btn btn-dark full-btn">
        CONFIRMAR COMPRA
    </button>
    </form>

                <a href="{{ route('catalog.index') }}" class="btn btn-outline full-btn">
                    SEGUIR COMPRANDO
                </a>
            </aside>
        </section>
    @else
        <section class="empty-state">
            <span class="eyebrow">CARRITO VACÍO</span>
            <h2>No tienes productos en tu carrito</h2>
            <p>Explora el catálogo y agrega productos antes de confirmar una compra.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-dark">VER CATÁLOGO</a>
        </section>
    @endif
</main>

</body>
</html>