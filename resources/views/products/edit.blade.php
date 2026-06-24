<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto | MarketPlacePro</title>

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
    <section class="page-title-row">
        <div>
            <span class="eyebrow">EDITAR PRODUCTO</span>
            <h1>{{ $product->name }}</h1>
            <p>Actualiza los datos principales del producto.</p>
        </div>
    </section>

    <section class="form-card">
        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="auth-form">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nombre del producto</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                    @error('name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="category_id">Categoría</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Selecciona una categoría</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price">Precio Bs.</label>
                    <input type="number" step="0.01" min="0.01" id="price" name="price" value="{{ old('price', $product->price) }}" required>
                    @error('price')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" min="0" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required>
                    @error('stock')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Estado</label>
                    <select id="status" name="status" required>
                        <option value="activo" {{ old('status', $product->status) === 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="inactivo" {{ old('status', $product->status) === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                        <option value="agotado" {{ old('status', $product->status) === 'agotado' ? 'selected' : '' }}>Agotado</option>
                    </select>
                    @error('status')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="image">Nueva imagen</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    @error('image')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="description">Descripción</label>
                    <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            @if ($product->image)
                <div class="current-image">
                    <p>Imagen actual:</p>
                    <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}">
                </div>
            @endif

            <button type="submit" class="btn btn-dark">ACTUALIZAR PRODUCTO</button>
        </form>
    </section>
</main>

</body>
</html>