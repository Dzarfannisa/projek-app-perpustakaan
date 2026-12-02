<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:600,700|poppins:400,500,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>

<header class="site-header">
    <div class="container header-row">
        <a href="{{ route('shop.home') }}" class="logo">Beauty <span>and</span> the Beast</a>

        <form class="search" action="{{ route('shop.home') }}" method="GET" role="search">
            @if (request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk atau brand" aria-label="Cari produk">
            <button type="submit" aria-label="Cari">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            </button>
        </form>

        <div class="header-actions">
            @guest
                <a href="{{ route('login') }}" class="btn-login">Masuk</a>
                <a href="{{ route('register') }}" class="btn-ghost">Daftar</a>
            @else
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="btn-login">Dashboard</a>
                @else
                                    <a href="{{ route('orders.index') }}" class="cart-link">Pesanan</a>
                    <a href="{{ route('cart.index') }}" class="cart-link">
                        Keranjang
                        @if (array_sum(session('cart', [])) > 0)
                            <span class="cart-badge">{{ array_sum(session('cart', [])) }}</span>
                        @endif
                    </a>
                    <span class="hello">Halo, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
                    <a href="{{ route('profile.edit') }}" class="btn-ghost">Profil</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            @endguest
        </div>
    </div>

    <nav class="container cat-nav" aria-label="Kategori">
        <a href="{{ route('shop.home', ['semua' => 1]) }}"
           class="{{ request()->has('semua') && ! request('kategori') ? 'active' : '' }}">
            <span class="dot">▦</span> Semua produk
        </a>
        @foreach ($categories ?? [] as $c)
            <a href="{{ route('shop.home', ['kategori' => $c->id]) }}"
               class="{{ request('kategori') == $c->id ? 'active' : '' }}">
                <span class="dot">{{ strtoupper(mb_substr($c->name, 0, 1)) }}</span> {{ $c->name }}
            </a>
        @endforeach
    </nav>
</header>

@if (session('error'))
    <div class="flash error"><div class="container">{{ session('error') }}</div></div>
@endif
@if (session('success'))
    <div class="flash success"><div class="container">{{ session('success') }}</div></div>
@endif

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-row">
        <div>
            <strong class="logo small">Beauty <span>and</span> the Beast</strong>
            <p>Produk kecantikan pilihan dengan harga yang jelas.</p>
        </div>
    </div>
    <p class="copy">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
</footer>

<button id="to-top" class="to-top" aria-label="Kembali ke atas" hidden>↑</button>
<script src="{{ asset('js/shop.js') }}"></script>
</body>
</html>