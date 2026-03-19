<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Miriam's Page</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { background-color: #f8fafc; color: #1e293b; font-family: 'Nunito', sans-serif; }

        /* ===== NAVBAR ===== */
        .app-navbar {
            background: #ffffff;
            border-bottom: 2px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
        }
        .app-navbar .container-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }

        /* Brand */
        .app-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            font-size: 1.4rem;
            font-weight: 800;
            color: #059669;
        }
        .app-brand:hover { color: #047857; text-decoration: none; }

        /* Right section — siempre visible */
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* Guests: Login / Register */
        .btn-login {
            color: #475569;
            font-weight: 600;
            text-decoration: none;
            padding: 0.4rem 0.9rem;
            border-radius: 0.5rem;
            transition: color 0.2s;
            font-size: 0.95rem;
        }
        .btn-login:hover { color: #059669; text-decoration: none; }

        .btn-register {
            background: #10b981;
            color: #ffffff;
            font-weight: 700;
            text-decoration: none;
            padding: 0.45rem 1.1rem;
            border-radius: 9999px;
            font-size: 0.9rem;
            transition: background 0.2s;
        }
        .btn-register:hover { background: #059669; color: #fff; text-decoration: none; }

        /* ===== CARRITO NAVBAR ===== */
        .cart-icon-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            padding: 0.35rem 0.5rem;
            border-radius: 0.5rem;
            transition: background 0.2s;
        }
        .cart-icon-wrap:hover { background: #f0fdf4; text-decoration: none; }
        .cart-icon-wrap svg {
            width: 26px;
            height: 26px;
            stroke: #334155;    /* Color fijo, no hereda */
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .cart-icon-wrap:hover svg { stroke: #059669; }
        .cart-count-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background: #10b981;
            color: #ffffff;
            font-size: 0.6rem;
            font-weight: 800;
            min-width: 17px;
            height: 17px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 3px;
            pointer-events: none;
            border: 2px solid #ffffff;
            transition: transform 0.2s;
            line-height: 1;
        }
        .cart-count-badge.bump { transform: scale(1.35); }

        /* ===== INFO USUARIO NAVBAR ===== */
        .user-info-wrap {
            position: relative;
        }
        .user-info-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.3rem 0.6rem;
            border-radius: 0.6rem;
            cursor: pointer;
            border: none;
            background: none;
            text-decoration: none;
            transition: background 0.2s;
        }
        .user-info-btn:hover { background: #f0fdf4; text-decoration: none; }
        .user-avatar {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.88rem;
            font-weight: 800;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(16,185,129,0.35);
        }
        .user-display-name {
            color: #059669;
            font-weight: 700;
            font-size: 0.95rem;
            white-space: nowrap;
            max-width: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .user-chevron {
            width: 14px;
            height: 14px;
            stroke: #059669;
            fill: none;
            flex-shrink: 0;
            transition: transform 0.2s;
        }

        /* Dropdown del usuario */
        .user-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.85rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            min-width: 200px;
            padding: 0.5rem;
            display: none;
            z-index: 2000;
        }
        .user-dropdown.open { display: block; }
        .user-dropdown-header {
            padding: 0.5rem 0.75rem 0.6rem;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 0.4rem;
        }
        .user-dropdown-header p:first-child { font-size: 0.75rem; color: #94a3b8; margin: 0; }
        .user-dropdown-header p:last-child  { font-size: 0.9rem; font-weight: 700; color: #1e293b; margin: 0; }
        .user-dropdown a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            color: #dc2626;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: background 0.15s;
        }
        .user-dropdown a:hover { background: #fef2f2; text-decoration: none; }
        .user-dropdown a svg { stroke: #dc2626; fill: none; width: 15px; height: 15px; flex-shrink: 0; }

        /* Divisor */
        .nav-divider {
            width: 1px;
            height: 26px;
            background: #e2e8f0;
            flex-shrink: 0;
        }

        /* Dropdown menu Bootstrap (para guest) */
        .dropdown-menu { border: 1px solid #e2e8f0; border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        /* ===== FIN INFO USUARIO ===== */

        /* ===== CARRITO SIDEBAR (Offcanvas) ===== */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100%;
            background: #ffffff;
            box-shadow: -5px 0 25px rgba(0,0,0,0.1);
            z-index: 3000;
            transition: right 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .cart-sidebar.open { right: 0; }
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(2px);
            z-index: 2999;
            display: none;
        }
        .cart-overlay.open { display: block; }

        .cart-sidebar-header {
            padding: 1.5rem;
            border-bottom: 2px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .cart-sidebar-header h2 { font-size: 1.25rem; font-weight: 800; color: #1e293b; margin: 0; }
        .close-cart { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #94a3b8; }
        .close-cart:hover { color: #ef4444; }

        .cart-items-list {
            flex-grow: 1;
            overflow-y: auto;
            padding: 1rem;
        }
        .cart-item {
            display: flex;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            align-items: center;
        }
        .cart-item-img { width: 60px; height: 60px; border-radius: 0.5rem; object-fit: cover; background: #f1f5f9; }
        .cart-item-info { flex-grow: 1; }
        .cart-item-name { font-weight: 700; color: #334155; font-size: 0.95rem; margin-bottom: 0.25rem; }
        .cart-item-price { color: #059669; font-weight: 700; font-size: 0.9rem; }
        
        .cart-item-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        .qty-btn {
            width: 24px;
            height: 24px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
            color: #64748b;
        }
        .qty-btn:hover { background: #f8fafc; color: #059669; border-color: #059669; }
        .qty-input {
            width: 40px;
            text-align: center;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            font-size: 0.85rem;
            padding: 1px 0;
        }
        .delete-item {
            color: #ef4444;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.25rem;
            margin-left: auto;
        }
        .delete-item:hover { transform: scale(1.1); }

        .cart-footer {
            padding: 1.5rem;
            background: #f8fafc;
            border-top: 2px solid #e2e8f0;
        }
        .cart-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .cart-total-label { font-size: 1rem; font-weight: 700; color: #64748b; }
        .cart-total-value { font-size: 1.4rem; font-weight: 800; color: #059669; }
        
        .checkout-btn {
            display: block;
            width: 100%;
            background: #10b981;
            color: white;
            text-align: center;
            padding: 0.85rem;
            border-radius: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.2s;
        }
        .checkout-btn:hover { background: #059669; text-decoration: none; color: #fff; }

        @media (max-width: 480px) {
            .cart-sidebar { width: 100%; right: -100%; }
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Page-specific styles -->
    @stack('styles')
</head>
<body class="antialiased">
    <div id="app">

        <!-- ===== NAVBAR PERSONALIZADO (sin colapso Bootstrap) ===== -->
        <nav class="app-navbar">
            <div class="container-inner">

                <!-- Brand / Logo -->
                <a class="app-brand" href="{{ url('/') }}">
                    <svg style="width:28px;height:28px;stroke:#059669;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24">
                        <path d="M20 7a4 4 0 10-8 0M4 19h16M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6M15 19v-6a2 2 0 00-2-2h-2a2 2 0 00-2 2v6"/>
                    </svg>
                    Miriam's Shop
                </a>

                <!-- Sección derecha — SIEMPRE VISIBLE -->
                <div class="navbar-right">

                    @guest
                        {{-- Guest: Login y Register --}}
                        @if (Route::has('login'))
                            <a class="btn-login" href="{{ route('login') }}">Iniciar Sesión</a>
                        @endif
                        @if (Route::has('register'))
                            <a class="btn-register" href="{{ route('register') }}">Registrarse</a>
                        @endif

                    @else
                        {{-- Autenticado: Carrito + Divisor + Usuario --}}
                        @php $cartCount = array_sum(array_column(session('cart', []), 'quantity')); @endphp

                        {{-- ÍCONO CARRITO --}}
                        <a href="javascript:void(0)" class="cart-icon-wrap" id="navbar-cart-link" title="Mi Carrito">
                            {{-- SVG con stroke fijo, no hereda color --}}
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 3h2l.4 2M7 13h10l4-9H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span id="navbar-cart-badge"
                                  class="cart-count-badge{{ $cartCount > 0 ? '' : ' d-none' }}">{{ $cartCount }}</span>
                        </a>

                        <div class="nav-divider"></div>

                        {{-- INFO USUARIO --}}
                        <div class="user-info-wrap" id="user-info-wrap">
                            <button type="button" class="user-info-btn" id="user-menu-toggle" title="{{ Auth::user()->name }}">
                                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                                <span class="user-display-name">{{ Auth::user()->name }}</span>
                                <svg class="user-chevron" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div class="user-dropdown" id="user-dropdown">
                                <div class="user-dropdown-header">
                                    <p>Sesión activa</p>
                                    <p>{{ Auth::user()->name }}</p>
                                </div>
                                <a href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <svg viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Cerrar Sesión
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                                    @csrf
                                </form>
                            </div>
                        </div>

                    @endauth
                </div>{{-- /navbar-right --}}

            </div>{{-- /container-inner --}}
        </nav>
        {{-- ===== FIN NAVBAR ===== --}}

        <main class="py-8">
            @yield('content')
        </main>

        @auth
        <!-- ===== CARRITO SIDEBAR ===== -->
        <div class="cart-overlay" id="cart-overlay"></div>
        <div class="cart-sidebar" id="cart-sidebar">
            <div class="cart-sidebar-header">
                <div class="flex flex-col">
                    <h2 class="text-xl font-extrabold text-slate-800">Tu Carrito</h2>
                    <a href="{{ route('payments.history') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1 mt-1 transition no-underline">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Ver historial de compras
                    </a>
                </div>
                <button class="close-cart" id="close-cart">&times;</button>
            </div>
            <div class="cart-items-list" id="cart-items-container">
                {{-- Se llena vía JS --}}
                <div class="text-center py-10 text-gray-400">Cargando carrito...</div>
            </div>
            <div class="cart-footer">
                <div class="cart-total-row">
                    <span class="cart-total-label">Subtotal</span>
                    <span class="cart-total-value" id="cart-total-price-sidebar">$0.00</span>
                </div>
                <a href="{{ route('payments.checkout') }}" class="checkout-btn">Finalizar Compra</a>
            </div>
        </div>
        @endauth
    </div>

    @stack('scripts')

    <script>
        // Toggle dropdown usuario
        (function() {
            var toggle = document.getElementById('user-menu-toggle');
            var dropdown = document.getElementById('user-dropdown');
            if (!toggle || !dropdown) return;

            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('open');
            });
            document.addEventListener('click', function() {
                if (dropdown) dropdown.classList.remove('open');
            });
        })();

        // ===== LÓGICA DEL CARRITO =====
        @auth
        (function() {
            const cartLink = document.getElementById('navbar-cart-link');
            const cartSidebar = document.getElementById('cart-sidebar');
            const cartOverlay = document.getElementById('cart-overlay');
            const closeCart = document.getElementById('close-cart');
            const cartItemsContainer = document.getElementById('cart-items-container');
            const cartTotalEl = document.getElementById('cart-total-price-sidebar');
            const cartBadge = document.getElementById('navbar-cart-badge');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            function toggleSidebar() {
                cartSidebar.classList.toggle('open');
                cartOverlay.classList.toggle('open');
                if (cartSidebar.classList.contains('open')) {
                    fetchCart();
                }
            }

            cartLink.addEventListener('click', toggleSidebar);
            closeCart.addEventListener('click', toggleSidebar);
            cartOverlay.addEventListener('click', toggleSidebar);

            window.fetchCart = function() {
                fetch('{{ route("cart.index") }}')
                    .then(r => r.json())
                    .then(data => renderCart(data));
            };

            function renderCart(data) {
                const { cart, total, count } = data;
                
                // Actualizar badge
                if (count > 0) {
                    cartBadge.textContent = count;
                    cartBadge.classList.remove('d-none');
                } else {
                    cartBadge.classList.add('d-none');
                }

                // Actualizar total
                cartTotalEl.textContent = `$${total}`;

                // Renderizar items
                if (Object.keys(cart).length === 0) {
                    cartItemsContainer.innerHTML = '<div class="text-center py-10 text-gray-400">Tu carrito está vacío</div>';
                    return;
                }

                let html = '';
                for (let id in cart) {
                    const item = cart[id];
                    html += `
                        <div class="cart-item" data-id="${id}">
                            <img src="${item.image || 'https://via.placeholder.com/60'}" class="cart-item-img" alt="${item.name}">
                            <div class="cart-item-info">
                                <div class="cart-item-name">${item.name}</div>
                                <div class="cart-item-price">$${Number(item.price).toFixed(2)}</div>
                                <div class="cart-item-actions">
                                    <button class="qty-btn" onclick="updateQty('${id}', -1)">-</button>
                                    <input type="text" class="qty-input" value="${item.quantity}" readonly>
                                    <button class="qty-btn" onclick="updateQty('${id}', 1)">+</button>
                                </div>
                            </div>
                            <button class="delete-item" onclick="removeItem('${id}')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    `;
                }
                cartItemsContainer.innerHTML = html;
            }

            window.updateQty = function(id, delta) {
                const item = document.querySelector(`.cart-item[data-id="${id}"]`);
                const input = item.querySelector('.qty-input');
                let newQty = parseInt(input.value) + delta;
                if (newQty < 1) return;

                fetch(`/cart/update/${id}`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ quantity: newQty })
                })
                .then(r => r.json())
                .then(data => renderCart(data));
            };

            window.removeItem = function(id) {
                if (!confirm('¿Eliminar producto del carrito?')) return;

                fetch(`/cart/remove/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => renderCart(data));
            };

            // Listener global para botones "Añadir al carrito" (para cuando se cargan dinámicamente)
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-cart');
                if (!btn) return;

                e.preventDefault();
                const url = btn.dataset.addUrl;

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    // Animación badge
                    cartBadge.textContent = data.count;
                    cartBadge.classList.remove('d-none');
                    cartBadge.classList.add('bump');
                    setTimeout(() => cartBadge.classList.remove('bump'), 300);

                    // Si el sidebar está abierto, refrescar
                    if (cartSidebar.classList.contains('open')) {
                        renderCart(data);
                    }
                    
                    // Feedback visual en el botón
                    btn.classList.add('added');
                    setTimeout(() => btn.classList.remove('added'), 1000);
                });
            });
        })();
        @endauth

        // Guard: guest en página protegida
        @guest
        if (typeof window !== 'undefined') {
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) window.location.replace('/');
            });
        }
        @endguest

        @auth
        if (window.location.pathname.includes('login') || window.location.pathname.includes('register')) {
            window.location.replace('/home');
        }
        @endauth
    </script>
</body>
</html>
