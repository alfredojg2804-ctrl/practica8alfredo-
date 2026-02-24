@extends('layouts.app')

@section('content')
<style>
    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
        padding: 2rem 0;
    }

    @media (max-width: 1200px) { .product-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 900px) { .product-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 600px) { .product-grid { grid-template-columns: 1fr; } }

    .product-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.25rem;
        overflow: visible;
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .product-card:hover {
        transform: translateY(-8px);
        border-color: #10b981;
        box-shadow: 0 20px 25px -5px rgba(16, 185, 129, 0.1);
    }

    .image-wrapper {
        width: 100%;
        height: 200px;
        background: #f1f5f9;
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem 1.25rem 0 0;
    }

    .product-img { width: 100%; height: 100%; object-fit: cover; }

    .info-section { padding: 1.25rem; flex-grow: 1; display: flex; flex-direction: column; }

    .price-tag { color: #10b981; font-size: 1.25rem; font-weight: 800; }

    .btn-buy {
        background: #10b981;
        color: #fff;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 700;
        font-size: 0.7rem;
        text-transform: uppercase;
        transition: all 0.2s;
    }

    .btn-buy:hover { background: #059669; }

    .search-container { max-width: 600px; margin: 0 auto 2rem; position: relative; }

    .search-input {
        width: 100%;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 9999px;
        padding: 0.75rem 1.25rem 0.75rem 3rem;
        color: #1e293b;
        outline: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .search-input:focus { border-color: #10b981; box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .pagination-wrapper { display: flex; justify-content: center; margin-top: 2rem; }
    
    .pagination a, .pagination span {
        padding: 0.5rem 0.75rem;
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #1e293b;
        border-radius: 0.375rem;
        text-decoration: none;
    }

    .pagination .active span { background: #10b981; border-color: #10b981; color: #fff; }

    /* Cart button on product card */
    .btn-cart {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(255,255,255,0.92);
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        transition: all 0.2s ease;
        color: #059669;
        z-index: 10;
    }
    .btn-cart:hover {
        background: #10b981;
        color: #fff;
        transform: scale(1.1);
    }
    .btn-cart.added {
        background: #10b981;
        color: #fff;
    }
    /* Auth modal overlay */
    .auth-modal-overlay {
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.45);
        z-index: 9000;
        display: none;
        align-items: center;
        justify-content: center;
    }
    .auth-modal-overlay.show { display: flex; }
    .auth-modal-box {
        background: #fff;
        border-radius: 1.25rem;
        padding: 2.5rem 2rem;
        max-width: 380px;
        width: 90%;
        text-align: center;
        box-shadow: 0 25px 50px rgba(0,0,0,0.25);
        animation: modalIn 0.25s ease;
    }
    @keyframes modalIn { from { transform: scale(0.85); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .auth-modal-title { font-size: 1.25rem; font-weight: 800; color: #1e293b; margin-bottom: 0.5rem; }
    .auth-modal-desc { color: #64748b; font-size: 0.9rem; margin-bottom: 1.5rem; }
    .auth-modal-btn-login {
        display: inline-block;
        background: #10b981;
        color: #fff;
        padding: 0.6rem 1.5rem;
        border-radius: 9999px;
        font-weight: 700;
        text-decoration: none;
        margin-right: 0.5rem;
        transition: background 0.2s;
    }
    .auth-modal-btn-login:hover { background: #059669; color: #fff; }
    .auth-modal-btn-register {
        display: inline-block;
        border: 2px solid #10b981;
        color: #10b981;
        padding: 0.6rem 1.5rem;
        border-radius: 9999px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
    }
    .auth-modal-btn-register:hover { background: #10b981; color: #fff; }
    .auth-modal-close {
        display: block;
        margin-top: 1rem;
        font-size: 0.8rem;
        color: #94a3b8;
        cursor: pointer;
        background: none;
        border: none;
    }
    .auth-modal-close:hover { color: #475569; }
</style>

<div class="row justify-content-center">
    <div class="col-md-11">
        <div class="text-center mb-6">
            <h2 class="text-3xl font-bold text-slate-800">Nuestros Productos</h2>
            <p class="text-slate-500">Explora lo mejor de nuestra tienda</p>
        </div>

        <form action="{{ route('welcome') }}" method="GET" class="search-container mb-4">
            <div class="relative">
                <svg class="search-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar productos..." class="search-input">
            </div>
        </form>

        @if(request('search'))
            <div class="flex justify-center mb-6">
                <div class="bg-emerald-50 border border-emerald-100 px-4 py-2 rounded-full flex items-center gap-3 shadow-sm">
                    <span class="text-sm text-emerald-800">
                        Resultados para "<span class="font-bold">{{ request('search') }}</span>" 
                        @if($products->total() > 0)
                            ({{ $products->total() }})
                        @endif
                    </span>
                    <a href="{{ route('welcome') }}" class="text-xs bg-emerald-600 text-white px-2 py-1 rounded-md hover:bg-emerald-700 transition no-underline">
                        Limpiar búsqueda
                    </a>
                </div>
            </div>
        @endif

        @if($products->count() === 0)
            <div class="text-center py-20 bg-white border border-dashed border-slate-300 rounded-3xl mt-4">
                <div class="mb-4">
                    <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-slate-900">No se encontraron productos</h3>
                <p class="text-slate-500 mt-1">Intenta con otro término de búsqueda o explora todos nuestros productos.</p>
            </div>
        @else
            <div class="product-grid">
                @foreach($products as $product)
                    @php
                        $img = $product->imagen ?? $product->image ?? $product->image_path;
                        $nombre = $product->nombre ?? $product->name;
                        $desc = $product->descripcion ?? $product->description;
                        $precio = $product->precio ?? $product->price;
                        $productId = $product->id;
                    @endphp
                    <div class="product-card">
                        <div class="image-wrapper">
                            @if($img)
                                <img src="{{ asset('storage/' . $img) }}" alt="{{ $nombre }}" class="product-img">
                            @else
                                <div class="flex items-center justify-center h-full text-slate-400 text-xs text-center p-4">SIN IMAGEN</div>
                            @endif
                            {{-- Cart button --}}
                            <button
                                class="btn-cart"
                                @auth data-product-id="{{ $productId }}" data-add-url="{{ route('cart.add', $productId) }}" @endauth
                                @guest data-auth-required="true" @endguest
                                title="Agregar al carrito"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-9H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </button>
                        </div>
                        <div class="info-section">
                            <h3 class="font-bold text-slate-800 mb-1">{{ $nombre }}</h3>
                            <p class="text-slate-500 text-xs mb-4 line-clamp-2">{{ $desc }}</p>
                            <div class="mt-auto flex items-center justify-between">
                                <span class="price-tag">${{ number_format($precio, 2) }}</span>
                                <button class="btn-buy">Comprar</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="pagination-wrapper">
                {{ $products->links('custom-pagination.custom') }}
            </div>
        @endif
    </div>
</div>

{{-- Modal de autenticación (solo para guests) --}}
@guest
<div id="auth-modal" class="auth-modal-overlay" role="dialog" aria-modal="true">
    <div class="auth-modal-box">
        <div style="font-size:2.5rem; margin-bottom:0.75rem;">🛒</div>
        <p class="auth-modal-title">¡Inicia sesión para comprar!</p>
        <p class="auth-modal-desc">Para agregar productos al carrito necesitas tener una cuenta.</p>
        <a href="{{ route('login') }}" class="auth-modal-btn-login">Iniciar Sesión</a>
        <a href="{{ route('register') }}" class="auth-modal-btn-register">Registrarse</a>
        <button class="auth-modal-close" id="close-auth-modal">Cancelar</button>
    </div>
</div>
@endguest

@push('scripts')
<script>
(function() {
    const isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};

    // Close auth modal
    const closeBtn = document.getElementById('close-auth-modal');
    const authModal = document.getElementById('auth-modal');
    if (closeBtn && authModal) {
        closeBtn.addEventListener('click', () => authModal.classList.remove('show'));
        authModal.addEventListener('click', function(e) {
            if (e.target === authModal) authModal.classList.remove('show');
        });
    }

    // Only handle guest clicks here for auth modal
    if (!isAuthenticated) {
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-cart');
            if (btn && btn.dataset.authRequired) {
                e.preventDefault();
                e.stopPropagation();
                authModal.classList.add('show');
            }
        });
    }
})();
</script>
@endpush

@endsection
