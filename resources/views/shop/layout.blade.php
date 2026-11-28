<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'NanoDeploi Shop')</title>
    <meta name="description" content="A demo Laravel store deployed to its own server by asking Claude, with NanoDeploi.">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}?v=1">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🛍️</text></svg>">
</head>
<body>
<div class="ribbon">
    Demo store · deployed by asking Claude with <a href="https://nanodeploi.com" target="_blank" rel="noopener">NanoDeploi</a> · no payments are taken
</div>
<header class="top">
    <a href="{{ route('home') }}" class="logo"><span class="mark"></span>NanoDeploi <b>Shop</b></a>
    <a href="{{ route('cart') }}" class="cart-link">Cart <span class="badge">{{ \App\Support\Cart::count() }}</span></a>
</header>
<main>
    @if (session('status'))
        <p class="flash">{{ session('status') }}</p>
    @endif
    @yield('content')
</main>
<footer>
    <p>Built with Laravel {{ app()->version() }} · Live at shop.nanodeploi.com · <a href="https://github.com/thirdrowlabs/nanodeploi-shop" target="_blank" rel="noopener">See the code</a></p>
    <p class="muted">“Deploy thirdrowlabs/nanodeploi-shop to shop.nanodeploi.com” was the whole deploy.</p>
</footer>
</body>
</html>
