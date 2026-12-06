<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Good food, good mood') · Canteen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('store') }}" aria-label="Canteen home">
                <span class="brand-mark">c.</span>
                <span>canteen<span class="brand-period">.</span></span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <a class="nav-menu-link" href="{{ route('store') }}">Menu</a>
                @auth
                    <a class="cart-link" href="{{ route('cart.index') }}">
                        Your cart
                        <span class="cart-count">{{ Auth::user()->cartItems()->sum('quantity') }}</span>
                    </a>
                    <div class="account-menu">
                        <span class="account-name">{{ Auth::user()->name }}</span>
                        @if (Auth::user()->isAdmin())
                            <span class="role-badge">Admin</span>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="text-link" type="submit">Log out</button>
                        </form>
                    </div>
                @else
                    <a class="text-link" href="{{ route('login') }}">Log in</a>
                    <a class="button button-small" href="{{ route('register') }}">Create account</a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('status'))
        <div class="flash-message" role="status">{{ session('status') }}</div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <a class="brand brand-footer" href="{{ route('store') }}"><span class="brand-mark">c.</span><span>canteen<span class="brand-period">.</span></span></a>
        <span>Made fresh. Served with a smile.</span>
        <span>© {{ date('Y') }} Canteen</span>
    </footer>
</body>
</html>
