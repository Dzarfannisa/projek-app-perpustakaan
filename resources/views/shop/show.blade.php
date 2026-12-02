@extends('layouts.shop')

@section('title', $product->name . ' - ' . config('app.name'))

@section('content')
<section class="container detail">
    <nav class="crumbs" aria-label="Navigasi">
        <a href="{{ route('shop.home') }}">Beranda</a>
        <span>›</span>
        @if ($product->category)
            <a href="{{ route('shop.home', ['kategori' => $product->category_id]) }}">{{ $product->category->name }}</a>
            <span>›</span>
        @endif
        <span>{{ $product->name }}</span>
    </nav>

    <div class="detail-grid">
        <div class="detail-media">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            @else
                <div class="card-placeholder" aria-hidden="true">{{ strtoupper(mb_substr($product->name, 0, 2)) }}</div>
            @endif
        </div>

        <div class="detail-info">
            @if ($product->brand)
                <span class="brand">{{ $product->brand }}</span>
            @endif
            <h1>{{ $product->name }}</h1>

            <div class="detail-price">
                <strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong>
                @if ($product->discount_percent)
                    <s>Rp{{ number_format($product->old_price, 0, ',', '.') }}</s>
                    <span class="badge-discount">Hemat {{ $product->discount_percent }}%</span>
                @endif
            </div>

            <dl class="detail-meta">
                <div><dt>Kategori</dt><dd>{{ $product->category->name ?? '-' }}</dd></div>
                <div><dt>SKU</dt><dd>{{ $product->sku }}</dd></div>
                <div>
                    <dt>Stok</dt>
                    <dd>
                        @if ($product->stock <= 0)
                            <span class="stock out">Stok habis</span>
                        @elseif ($product->stock <= 5)
                            <span class="stock low">Sisa {{ $product->stock }}</span>
                        @else
                            <span class="stock ok">Tersedia ({{ $product->stock }})</span>
                        @endif
                    </dd>
                </div>
            </dl>

            <div class="buy-box">
                @guest
                    <a href="{{ route('login') }}" class="btn-buy">Masuk untuk membeli</a>
                    <p class="hint">Belum punya akun? <a href="{{ route('register') }}">Daftar dulu</a></p>
                @else
                    @if (auth()->user()->isAdmin())
                        <p class="hint">Kamu login sebagai admin.</p>
                        <a href="{{ route('products.edit', $product) }}" class="btn-ghost">Edit produk ini</a>
                    @elseif ($product->stock <= 0)
                        <button class="btn-buy" disabled>Stok habis</button>
                    @elseif (\Illuminate\Support\Facades\Route::has('cart.add'))
                        <form method="POST" action="{{ route('cart.add', $product) }}" class="buy-form">
                            @csrf
                            <label for="qty">Jumlah</label>
                            <input type="number" id="qty" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                            <button type="submit" class="btn-buy">Tambah ke keranjang</button>
                        </form>
                    @else
                        <button class="btn-buy" disabled>Keranjang segera hadir</button>
                    @endif
                @endguest
            </div>
        </div>
    </div>

    @if ($related->count())
        <h2 class="band-title related-title">Produk serupa</h2>
        <div class="grid">
            @foreach ($related as $item)
                @include('partials.product-card', ['product' => $item])
            @endforeach
        </div>
    @endif
</section>
@endsection