<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="wrap header-row">
            <a href="{{ route('home') }}" class="logo">Nook <span>&amp;</span> Kiln</a>

            <button type="button" class="nav-toggle" id="navToggle" aria-label="Menu">Menu</button>

            <nav class="main-nav" id="mainNav">
                <a href="{{ route('shop') }}">Shop</a>
                <a href="{{ route('cart') }}">Cart ({{ $cartCount }})</a>
            </nav>

            <form action="{{ route('shop') }}" method="get" class="search-form">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search pots…" aria-label="Search">
            </form>
        </div>
    </header>

    <main class="wrap">
        @if (session('status'))
            <p class="flash ok">{{ session('status') }}</p>
        @endif
        @if (session('error'))
            <p class="flash bad">{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <p>Nook &amp; Kiln &middot; Small-batch ceramics. Orders ship within 5 working days.</p>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
