<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarketPlacePro | Compra y vende en línea</title>

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v=10">
</head>
<body>

<header class="site-header">
    <div class="topbar">
        <a href="{{ url('/') }}" class="brand" aria-label="MarketPlacePro inicio">
            <span class="brand-icon" aria-hidden="true">
                <svg viewBox="0 0 48 48">
                    <path d="M8 7h19.8c1.1 0 2.2.4 3 1.2l10 10c1.6 1.6 1.6 4.1 0 5.7L24.1 40.6c-1.6 1.6-4.1 1.6-5.7 0L5.8 28c-.8-.8-1.2-1.9-1.2-3V10.4C4.6 8.5 6.1 7 8 7Z"/>
                    <circle cx="16" cy="18" r="3.2"/>
                </svg>
            </span>
            <span>MarketPlacePro</span>
        </a>

        <form class="search-bar" action="{{ url('/catalogo') }}" method="GET">
            <span class="search-icon" aria-hidden="true">⌕</span>
            <input type="search" name="buscar" placeholder="Buscar productos cuando ingreses al marketplace">
            <button type="submit">SEARCH</button>
        </form>

        <div class="nav-actions">
            <a href="{{ url('/register') }}?tipo=vendedor" class="nav-btn">VENDER</a>
            <a href="{{ url('/register') }}" class="nav-btn">REGISTRARSE</a>
            <a href="{{ url('/login') }}" class="nav-btn nav-btn-dark">INICIAR SESIÓN</a>
        </div>
    </div>

    <nav class="category-nav" aria-label="Navegación principal">
        <a href="#inicio">INICIO</a>
        <a href="#problema">SOLUCIÓN</a>
        <a href="#features">FUNCIONES</a>
        <a href="#planes">PLANES</a>
        <a href="#opiniones">OPINIONES</a>
        <a href="#registro">REGISTRO</a>
        <a href="#footer">CONTACTO</a>
    </nav>
</header>

<main>

<section id="inicio" class="hero">
    <div class="hero-copy">
        <span class="eyebrow">MARKETPLACE PARA EMPRENDEDORES</span>

        <h1>Compra y vende productos de forma simple, segura y local</h1>

        <p>
            MarketPlacePro ayuda a compradores y vendedores a organizar productos,
            compras, ventas y comprobantes desde una sola plataforma.
        </p>

        <div class="hero-actions">
            <a href="{{ url('/catalogo') }}" class="btn btn-dark">EXPLORAR PRODUCTOS</a>
            <a href="{{ url('/register') }}?tipo=vendedor" class="btn btn-outline">EMPEZAR A VENDER</a>
        </div>

        <div class="hero-points">
            <article>
                <span>01</span>
                <strong>Compra con claridad</strong>
                <p>Consulta productos, precios y detalles antes de comprar.</p>
            </article>

            <article>
                <span>02</span>
                <strong>Vende sin desorden</strong>
                <p>Publica productos y administra tu stock desde tu cuenta.</p>
            </article>

            <article>
                <span>03</span>
                <strong>Registra movimientos</strong>
                <p>Guarda compras, ventas y comprobantes generados.</p>
            </article>
        </div>
    </div>

    <div class="hero-visual" aria-label="Collage de productos">
        
        <img class="hero-card hero-card-three" src="{{ asset('img/hero-product-fashion.jpg') }}" alt="Producto de moda">
        <img class="hero-card hero-card-two" src="{{ asset('img/hero-marketplace-main.jpg') }}" alt="Marketplace moderno">
        <img class="hero-card hero-card-one" src="{{ asset('img/hero-product-tech.jpg') }}" alt="Producto tecnológico">
        
    </div>
</section>

<section id="problema" class="section split-section">
    <div class="split-title">
        <span class="eyebrow">PROBLEMA / SOLUCIÓN</span>
        <h2>Vender por redes sociales puede volverse desordenado</h2>
    </div>

    <div class="solution-cards">
        <article>
            <span>ANTES</span>
            <h3>Ventas por mensajes</h3>
            <p>Los productos se pierden entre publicaciones, chats, capturas y consultas repetidas.</p>
        </article>

        <article>
            <span>AHORA</span>
            <h3>Catálogo organizado</h3>
            <p>Cada producto puede tener imagen, precio, stock, descripción y estado visible.</p>
        </article>

        <article>
            <span>CONTROL</span>
            <h3>Compras y ventas claras</h3>
            <p>El usuario puede revisar compras, ventas, comprobantes y movimientos desde su cuenta.</p>
        </article>
    </div>
</section>

<section id="features" class="section">
    <div class="section-heading">
        <h2>Funciones principales del sistema</h2>
        <p>Lo necesario para que MarketPlacePro funcione como una plataforma de compra y venta organizada.</p>
    </div>

    <div class="feature-image-grid">
        <article>
            <img src="{{ asset('img/feature-products.jpg') }}" alt="Publicación de productos">
            <span>01</span>
            <h3>Publicación de productos</h3>
            <p>Registra productos con imagen, precio, categoría, descripción y stock.</p>
        </article>

        <article>
            <img src="{{ asset('img/feature-inventory.jpg') }}" alt="Control de inventario">
            <span>02</span>
            <h3>Control de inventario</h3>
            <p>Administra productos disponibles, vendidos o desactivados.</p>
        </article>

        <article>
            <img src="{{ asset('img/feature-cart.jpg') }}" alt="Carrito de compras">
            <span>03</span>
            <h3>Carrito de compras</h3>
            <p>Agrega productos y confirma una compra simulada desde el sistema.</p>
        </article>

        <article>
            <img src="{{ asset('img/feature-receipts.jpg') }}" alt="Historial y comprobantes">
            <span>04</span>
            <h3>Historial y comprobantes</h3>
            <p>Consulta compras, ventas y comprobantes generados por cada operación.</p>
        </article>
    </div>
</section>

<section id="planes" class="section pricing-section">
    <div class="section-heading">
        <h2>Planes para cada tipo de vendedor</h2>
        <p>Empieza gratis y mejora tu visibilidad cuando tu tienda crezca.</p>
    </div>

    <div class="pricing-grid">
        <article class="plan-card">
            <h3>Freemium</h3>
            <p class="plan-price">Bs. 0</p>
            <ul>
                <li>Publicación básica de productos</li>
                <li>Perfil de usuario</li>
                <li>Catálogo público</li>
                <li>Historial de compras</li>
                <li>Gestión básica de ventas</li>
            </ul>
            <a href="{{ url('/register') }}?tipo=vendedor&plan=freemium" class="btn btn-outline">EMPEZAR GRATIS</a>
        </article>

        <article class="plan-card plan-featured">
            <span class="plan-label">MÁS POPULAR</span>
            <h3>Pro</h3>
            <p class="plan-price">Bs. 50/mes</p>
            <ul>
                <li>Todo lo del plan Freemium</li>
                <li>Mayor visibilidad para productos</li>
                <li>Estadísticas básicas de ventas</li>
                <li>Gestión avanzada de publicaciones</li>
                <li>Productos destacados</li>
                <li>Acceso a reportes de rendimiento</li>
            </ul>
            <a href="{{ url('/register') }}?tipo=vendedor&plan=pro" class="btn btn-dark">ELEGIR PRO</a>
        </article>

        <article class="plan-card">
            <h3>Enterprise</h3>
            <p class="plan-price">Personalizado</p>
            <ul>
                <li>Todo lo del plan Pro</li>
                <li>Soporte prioritario</li>
                <li>Gestión multiusuario</li>
                <li>Reportes avanzados</li>
                <li>Mayor capacidad de publicaciones</li>
                <li>Herramientas para alto volumen de ventas</li>
                <li>Personalización de tienda</li>
                <li>Control avanzado de comisiones y ventas</li>
            </ul>
            <a href="{{ url('/register') }}?tipo=vendedor&plan=enterprise" class="btn btn-outline">CONTACTAR</a>
        </article>
    </div>
</section>

<section id="opiniones" class="section testimonials-section">
    <div class="section-heading">
        <h2>Lo que opinan nuestros usuarios</h2>
        <p>Comentarios de personas que buscan una forma más ordenada de comprar y vender.</p>
    </div>

    <div class="testimonial-grid">
        <article>
            <div class="avatar">C</div>
            <p>“Pude publicar mis productos rápido y tenerlos ordenados en un solo lugar.”</p>
            <strong>Vendedora de accesorios</strong>
        </article>

        <article>
            <div class="avatar">D</div>
            <p>“Me gusta que puedo revisar el detalle del producto y guardar mi comprobante.”</p>
            <strong>Comprador frecuente</strong>
        </article>

        <article>
            <div class="avatar">V</div>
            <p>“Antes vendía por mensajes y era difícil controlar pedidos. Ahora todo se ve más claro.”</p>
            <strong>Emprendedora local</strong>
        </article>

        <article>
            <div class="avatar">A</div>
            <p>“La plataforma se siente moderna, ideal para vender sin crear una tienda propia.”</p>
            <strong>Vendedor independiente</strong>
        </article>
    </div>
</section>

<section id="registro" class="section register-section">
    <div class="register-copy">
        <span class="eyebrow">REGISTRO</span>
        <h2>Elige cómo quieres empezar</h2>
        <p>
            Elige como te registrarás según tu tipo de cuenta.
        </p>

        <img class="register-preview" src="{{ asset('img/register-preview.jpg') }}" alt="Vista previa de registro">
    </div>

    <div class="role-box">
        <div class="role-tabs" role="tablist" aria-label="Tipo de registro">
            <button type="button" class="role-tab active" data-role="comprador">COMPRADOR</button>
            <button type="button" class="role-tab" data-role="vendedor">VENDEDOR</button>
        </div>

        <div class="role-panel active" data-panel="comprador">
            <h3>Registro de comprador</h3>
            <p>Ideal para explorar productos, comprar y consultar comprobantes.</p>

            <ul>
                <li>Nombre completo</li>
                <li>Correo electrónico</li>
                <li>Categorías de interés</li>
            </ul>

            <a href="{{ url('/register') }}?tipo=comprador" class="btn btn-dark">REGISTRARME COMO COMPRADOR</a>
        </div>

        <div class="role-panel" data-panel="vendedor">
            <h3>Registro de vendedor</h3>
            <p>Ideal para publicar productos, administrar stock y revisar ventas.</p>

            <ul>
                <li>Nombre completo</li>
                <li>Correo electrónico</li>
                <li>Nombre de tienda o negocio</li>
                <li>Categoría principal de venta</li>
                <li>Teléfono de contacto</li>
            </ul>

            <a href="{{ url('/register') }}?tipo=vendedor" class="btn btn-dark">REGISTRARME COMO VENDEDOR</a>
        </div>
    </div>
</section>

</main>

<footer id="footer" class="footer">
    <div class="footer-grid">
        <div>
            <a href="{{ url('/') }}" class="footer-brand">
                <span class="brand-icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48">
                        <path d="M8 7h19.8c1.1 0 2.2.4 3 1.2l10 10c1.6 1.6 1.6 4.1 0 5.7L24.1 40.6c-1.6 1.6-4.1 1.6-5.7 0L5.8 28c-.8-.8-1.2-1.9-1.2-3V10.4C4.6 8.5 6.1 7 8 7Z"/>
                        <circle cx="16" cy="18" r="3.2"/>
                    </svg>
                </span>
                MarketPlacePro
            </a>
            <p>Compra, vende y descubre productos en una plataforma organizada.</p>
        </div>

        <div>
            <h4>Landing</h4>
            <a href="#problema">Solución</a>
            <a href="#features">Funciones</a>
            <a href="#planes">Planes</a>
            <a href="#opiniones">Opiniones</a>
        </div>

        <div>
            <h4>Cuenta</h4>
            <a href="{{ url('/register') }}">Registrarse</a>
            <a href="{{ url('/login') }}">Iniciar sesión</a>
            <a href="{{ url('/register') }}?tipo=vendedor">Vender</a>
        </div>

        <div>
            <h4>Legal</h4>
            <a href="{{ url('/terminos') }}">Términos</a>
            <a href="{{ url('/privacidad') }}">Privacidad</a>
            <a href="{{ url('/contacto') }}">Contacto</a>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 MarketPlacePro. Todos los derechos reservados.</p>
    </div>
</footer>

<script src="{{ asset('js/landing.js') }}?v=10"></script>
</body>
</html>