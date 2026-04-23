<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Purrfect Bites | Professional Cat Food Shop' }}</title>
    <meta name="description" content="Premium cat food, wet meals, and nutrition-first treats for modern pet parents.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="topbar">
            <div class="topbar-inner">
                <p>Premium feline nutrition curated for modern homes.</p>
                <div class="topbar-meta">
                    <span>Fresh-stock guarantee</span>
                    <span>Fast city delivery</span>
                </div>
            </div>
        </div>

        <div class="nav-shell">
            <div class="nav-container">
                <a href="{{ route('home') }}" class="logo">
                    <span class="logo-mark">PB</span>
                    <span class="logo-copy">
                        <strong>Purrfect Bites</strong>
                        <small>Premium Cat Food</small>
                    </span>
                </a>

                <nav class="nav-links">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('products.index') }}">Shop</a>
                    <a href="{{ route('products.index', ['category' => 'Wet Food']) }}">Wet Food</a>
                    <a href="{{ route('products.index', ['category' => 'Treats']) }}">Treats</a>
                    <a href="{{ route('products.index', ['life_stage' => 'Kitten']) }}">Kitten Care</a>
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}">Admin</a>
                        @endif
                    @endauth
                </nav>

                <div class="nav-actions">
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="nav-ghost">Dashboard</a>
                        @endif
                        <a href="{{ route('cart.index') }}" class="cart-icon">
                            <span class="cart-label">Cart</span>
                            <span class="cart-count">{{ auth()->user()->cartItems()->count() }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="logout-button">Logout</button>
                        </form>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="nav-ghost">Login</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="nav-pill">Create Account</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if (session('success'))
        <div class="flash-message success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="flash-message error">
            {{ $errors->first() }}
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-content">
            <div class="footer-col">
                <h4>Purrfect Bites</h4>
                <p>Premium cat nutrition with a modern e-commerce experience, trusted ingredients, and dependable delivery for everyday feeding routines.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <div class="footer-links">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('products.index') }}">Shop All</a>
                    <a href="{{ route('products.index', ['life_stage' => 'Kitten']) }}">Kitten Meals</a>
                    <a href="{{ route('products.index', ['life_stage' => 'Senior']) }}">Senior Nutrition</a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Store Promise</h4>
                <div class="footer-links">
                    <a href="#">Fast Dhaka delivery</a>
                    <a href="#">Fresh-stock guarantee</a>
                    <a href="#">Vet-informed formulas</a>
                    <a href="#">Secure checkout flow</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; {{ date('Y') }} Purrfect Bites. All rights reserved.
        </div>
    </footer>
</body>
</html>
