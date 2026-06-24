<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis productos | MarketPlacePro</title>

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

    <div class="header-actions">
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
            <span class="eyebrow">GESTIÓN DE PRODUCTOS</span>
            <h1>Mis productos</h1>
            <p>Administra los productos publicados por tu tienda.</p>
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-dark">NUEVO PRODUCTO</a>
    </section>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($products->count() > 0)
        <section class="products-grid">
            @foreach ($products as $product)
                <article class="seller-product-card">
                    <div class="seller-product-image">
                        @if ($product->image)
                            <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <div class="seller-product-placeholder">Sin imagen</div>
                        @endif
                    </div>

                    <div class="seller-product-body">
                        <div class="seller-product-top">
                            <span class="product-category">{{ $product->category->name }}</span>

                            <span class="status status-{{ $product->status }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </div>

                        <h2>{{ $product->name }}</h2>

                        <p class="seller-product-description">
                            {{ $product->description ? Str::limit($product->description, 90) : 'Sin descripción registrada.' }}
                        </p>

                        <div class="seller-product-meta">
                            <strong>Bs. {{ number_format($product->price, 2) }}</strong>
                            <span>Stock: {{ $product->stock }}</span>
                        </div>

                        <div class="seller-product-actions">
                            <a href="{{ route('products.show', $product) }}">VER</a>
                            <a href="{{ route('products.edit', $product) }}">EDITAR</a>

                            <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">ELIMINAR</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <div class="pagination-box">
            {{ $products->links() }}
        </div>
    @else
        <section class="empty-state">
            <span class="eyebrow">SIN PRODUCTOS</span>
            <h2>Aún no tienes productos registrados</h2>
            <p>
                Empieza creando tu primer producto. Luego podrás editarlo, eliminarlo
                o verlo publicado en tu catálogo.
            </p>
            <a href="{{ route('products.create') }}" class="btn btn-dark">CREAR PRODUCTO</a>
        </section>
    @endif
</main>

</body>
</html>