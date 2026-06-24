<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo | MarketPlacePro</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=7">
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
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-outline">DASHBOARD</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline">CERRAR SESIÓN</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline">INICIAR SESIÓN</a>
            <a href="{{ route('register') }}" class="btn btn-dark">REGISTRARSE</a>
        @endauth
    </div>
</header>

<main class="dashboard-page">
    <section class="catalog-hero">
        <div>
            <span class="eyebrow">CATÁLOGO</span>
            <h1>Explora productos disponibles</h1>
            <p>Productos reales publicados por vendedores registrados en MarketPlacePro.</p>
        </div>
    </section>

    <section class="catalog-layout">
        <aside class="catalog-sidebar">
            <form method="GET" action="{{ route('catalog.index') }}" class="catalog-filter">
                <div class="form-group">
                    <label for="buscar">Buscar</label>
                    <input
                        type="search"
                        id="buscar"
                        name="buscar"
                        value="{{ request('buscar') }}"
                        placeholder="Nombre del producto"
                    >
                </div>

                <div class="form-group">
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria">
                        <option value="">Todas las categorías</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('categoria') === $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="precio">Precio máximo</label>
                    <select id="precio" name="precio">
                        <option value="">Sin límite</option>
                        <option value="50" {{ request('precio') == '50' ? 'selected' : '' }}>Hasta Bs. 50</option>
                        <option value="100" {{ request('precio') == '100' ? 'selected' : '' }}>Hasta Bs. 100</option>
                        <option value="200" {{ request('precio') == '200' ? 'selected' : '' }}>Hasta Bs. 200</option>
                        <option value="500" {{ request('precio') == '500' ? 'selected' : '' }}>Hasta Bs. 500</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-dark">FILTRAR</button>

                <a href="{{ route('catalog.index') }}" class="btn btn-outline">LIMPIAR</a>
            </form>
        </aside>

        <section>
            @if ($products->count() > 0)
                <div class="catalog-products-grid">
                    @foreach ($products as $product)
                        @php
                            $imagePath = $product->image ? public_path('uploads/products/' . $product->image) : null;
                        @endphp

                        <article class="catalog-product-card">
                            <a href="{{ route('catalog.show', $product) }}" class="catalog-product-image">
                                @if ($product->image && file_exists($imagePath))
                                    <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <div class="seller-product-placeholder">Sin imagen</div>
                                @endif
                            </a>

                            <div class="catalog-product-body">
                                <span class="product-category">{{ $product->category->name }}</span>

                                <h2>
                                    <a href="{{ route('catalog.show', $product) }}">
                                        {{ $product->name }}
                                    </a>
                                </h2>

                                <p>{{ \Illuminate\Support\Str::limit($product->description, 75) }}</p>

                                <div class="catalog-product-meta">
                                    <strong>Bs. {{ number_format($product->price, 2) }}</strong>
                                    <span>Stock: {{ $product->stock }}</span>
                                </div>

                                <div class="catalog-product-store">
                                    Vendido por:
                                    <strong>{{ $product->user->store_name ?? $product->user->name }}</strong>
                                </div>

                                <a href="{{ route('catalog.show', $product) }}" class="btn btn-dark catalog-btn">
                                    VER PRODUCTO
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pagination-box">
                    {{ $products->links() }}
                </div>
            @else
                <section class="empty-state">
                    <span class="eyebrow">SIN RESULTADOS</span>
                    <h2>No se encontraron productos</h2>
                    <p>Prueba cambiando los filtros o realizando otra búsqueda.</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-dark">VER TODO</a>
                </section>
            @endif
        </section>
    </section>
</main>

</body>
</html>