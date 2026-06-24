<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | MarketPlacePro</title>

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
        <a href="{{ route('catalog.index') }}" class="btn btn-outline">VOLVER AL CATÁLOGO</a>

        @auth
            <a href="{{ route('cart.index') }}" class="btn btn-outline">MI CARRITO</a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">DASHBOARD</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-dark">INICIAR SESIÓN</a>
        @endauth
    </div>
</header>

<main class="dashboard-page">
    @php
        $imagePath = $product->image ? public_path('uploads/products/' . $product->image) : null;
    @endphp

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

    <section class="public-product-detail">
        <div>
            @if ($product->image && file_exists($imagePath))
                <img class="public-product-img" src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="public-product-img seller-product-placeholder">Sin imagen</div>
            @endif
        </div>

        <div class="public-product-info">
            <span class="eyebrow">{{ $product->category->name }}</span>

            <h1>{{ $product->name }}</h1>

            <p class="detail-price">Bs. {{ number_format($product->price, 2) }}</p>

            <p>
                <strong>Stock disponible:</strong> {{ $product->stock }}
            </p>

            <p>
                <strong>Vendedor:</strong> {{ $product->user->store_name ?? $product->user->name }}
            </p>

            <p>
                <strong>Ciudad:</strong> {{ $product->user->city ?? 'No especificada' }}
            </p>

            <p class="detail-description">
                {{ $product->description ?? 'Este producto no tiene descripción registrada.' }}
            </p>

            @auth
                @if ($product->user_id === auth()->id())
                    <div class="alert alert-error">
                        No puedes comprar un producto publicado por tu propia cuenta.
                    </div>
                @else
                    <form method="POST" action="{{ route('cart.store') }}" class="add-cart-form">
                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="form-group cart-quantity-box">
                            <label for="quantity">Cantidad</label>
                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                min="1"
                                max="{{ $product->stock }}"
                                value="1"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-dark">
                            AGREGAR AL CARRITO
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-dark">
                    INICIAR SESIÓN PARA COMPRAR
                </a>
            @endauth
        </div>
    </section>
</main>

</body>
</html>