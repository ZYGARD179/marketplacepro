<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=7">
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

    <a href="{{ route('products.index') }}" class="btn btn-outline">VOLVER</a>
</header>

<main class="dashboard-page">
    <section class="product-detail">
        <div>
            @if ($product->image)
                <img class="product-detail-img" src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="product-detail-img detail-placeholder">Sin imagen</div>
            @endif
        </div>

        <div class="product-detail-info">
            <span class="eyebrow">{{ $product->category->name }}</span>
            <h1>{{ $product->name }}</h1>

            <p class="detail-price">Bs. {{ number_format($product->price, 2) }}</p>

            <p>
                <strong>Stock:</strong> {{ $product->stock }}
            </p>

            <p>
                <strong>Estado:</strong>
                <span class="status status-{{ $product->status }}">{{ ucfirst($product->status) }}</span>
            </p>

            <p class="detail-description">
                {{ $product->description ?? 'Este producto no tiene descripción registrada.' }}
            </p>

            <div class="hero-actions">
                <a href="{{ route('products.edit', $product) }}" class="btn btn-dark">EDITAR</a>

                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline">ELIMINAR</button>
                </form>
            </div>
        </div>
    </section>
</main>

</body>
</html>