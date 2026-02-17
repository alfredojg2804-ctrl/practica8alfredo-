<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Oliver Diaz - Tienda</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <style>
            /* Estilos para que las tarjetas sean uniformes y el diseño oscuro se vea profesional */
            body { background-color: #0a0a0a; color: #EDEDEC; font-family: 'Instrument Sans', sans-serif; }

            .product-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 2rem;
                padding: 2rem 0;
            }

            @media (max-width: 1200px) {
                .product-grid {
                    grid-template-columns: repeat(3, 1fr);
                }
            }

            @media (max-width: 900px) {
                .product-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            @media (max-width: 600px) {
                .product-grid {
                    grid-template-columns: 1fr;
                }
            }

            .product-card {
                background: #161615;
                border: 1px solid #3E3E3A;
                border-radius: 1.25rem;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                height: 100%;
                transition: all 0.3s ease;
            }

            .product-card:hover {
                transform: translateY(-8px);
                border-color: #f53003;
                box-shadow: 0 10px 30px -10px rgba(245, 48, 3, 0.3);
            }

            .image-wrapper {
                width: 100%;
                height: 260px;
                background: #2a2a2a;
                position: relative;
            }

            .product-img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .info-section {
                padding: 1.5rem;
                flex-grow: 1;
                display: flex;
                flex-direction: column;
            }

            .price-tag {
                color: #f53003;
                font-size: 1.5rem;
                font-weight: 900;
            }

            .btn-buy {
                background: #fff;
                color: #000;
                padding: 0.5rem 1.25rem;
                border-radius: 0.5rem;
                font-weight: 700;
                font-size: 0.75rem;
                text-transform: uppercase;
                transition: all 0.2s;
            }

            .btn-buy:hover { background: #f53003; color: #fff; }

            .no-img-text {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100%;
                color: #555;
                font-size: 0.8rem;
                letter-spacing: 1px;
            }

            /* Estilos para la paginación */
            .pagination-wrapper {
                display: flex;
                justify-content: center;
                margin-top: 3rem;
            }

            .pagination {
                display: flex;
                list-style: none;
                padding: 0;
                margin: 0;
                gap: 0.5rem;
            }

            .pagination li {
                display: inline-block;
            }

            .pagination a, .pagination span {
                display: inline-block;
                padding: 0.75rem 1rem;
                background: #161615;
                border: 1px solid #3E3E3A;
                color: #EDEDEC;
                text-decoration: none;
                border-radius: 0.5rem;
                transition: all 0.3s ease;
                font-size: 0.9rem;
            }

            .pagination a:hover {
                background: #f53003;
                border-color: #f53003;
                color: #fff;
            }

            .pagination .active span {
                background: #f53003;
                border-color: #f53003;
                color: #fff;
            }

            .pagination .disabled span {
                background: #0a0a0a;
                border-color: #2a2a2a;
                color: #666;
                cursor: not-allowed;
            }

            /* Información de resultados */
            .results-info {
                text-align: center;
                margin-bottom: 1rem;
                font-size: 0.875rem;
                color: #9CA3AF;
            }
        </style>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="p-6 lg:p-12">

        <header class="max-w-7xl mx-auto w-full flex justify-end mb-10">
            @if (Route::has('login'))
                <nav class="flex gap-6 text-sm">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="hover:text-orange-500">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-orange-500">Log in</a>
                        <a href="{{ route('register') }}" class="border border-[#3E3E3A] px-4 py-1.5 rounded-lg hover:bg-white hover:text-black">Register</a>
                    @endauth
                </nav>
            @endif
        </header>

        <main class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-extrabold mb-3">Nuestros Productos</h1>
                <p class="text-gray-500">Explora lo mejor de nuestra tienda</p>
                @if($products->total() > 0)
                    <div class="mt-4">
                        <span class="text-sm text-gray-400">
                            Mostrando {{ $products->firstItem() }} - {{ $products->lastItem() }} de {{ $products->total() }} productos
                        </span>
                    </div>
                @endif
            </div>

            @if($products->count() === 0)
                <div class="text-center py-20 border border-dashed border-[#3E3E3A] rounded-3xl">
                    <p class="text-gray-600">Aún no hay productos cargados.</p>
                </div>
            @else
                <div class="product-grid">
                    @foreach($products->items() as $product)
                        @php
                            // Lógica para detectar nombres de columnas automáticamente
                            $nombre = $product->nombre ?? $product->name ?? 'Producto sin nombre';
                            $desc = $product->descripcion ?? $product->description ?? '';
                            $precio = $product->precio ?? $product->price ?? 0;
                            $img = $product->imagen ?? $product->image ?? $product->image_path;
                        @endphp

                        <div class="product-card">
                            <div class="image-wrapper">
                                @if($img)
                                    <img src="{{ asset('storage/' . $img) }}" alt="{{ $nombre }}" class="product-img">
                                @else
                                    <div class="no-img-text">SIN IMAGEN</div>
                                @endif
                            </div>

                            <div class="info-section">
                                <h2 class="text-lg font-bold mb-1">{{ $nombre }}</h2>
                                <p class="text-gray-500 text-xs mb-6 line-clamp-2">{{ $desc }}</p>

                                <div class="mt-auto flex items-center justify-between">
                                    <span class="price-tag">${{ number_format($precio, 2) }}</span>
                                    <button class="btn-buy">Comprar</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- Controles de paginación -->
                <div class="pagination-wrapper">
                    {{ $products->links('custom-pagination.custom') }}
                </div>
            @endif
        </main>

        <footer class="mt-20 text-center text-gray-600 text-xs">
            &copy; {{ date('Y') }} Oliver Diaz - Todos los derechos reservados.
        </footer>
    </body>
</html>
