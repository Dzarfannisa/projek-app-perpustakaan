@extends('layouts.shop')

@section('title', $product->name . ' - ' . config('app.name'))

@section('content')
<section class="container cart-page">
    <p class="hint"><a href="{{ route('shop.home') }}">← Kembali belanja</a></p>

    @if (session('error'))
        <p class="field-error">{{ session('error') }}</p>
    @endif

    <div class="cart-layout order-layout">
        <div>
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="max-width:100%;border-radius:16px;">
            @endif
        </div>

        <aside class="cart-summary">
            @if ($product->brand)
                <p class="hint">{{ $product->brand }}</p>
            @endif
            <h1 class="page-title">{{ $product->name }}</h1>
            <p class="hint">{{ $product->category->name ?? '' }}</p>

            <p class="pay-total">
                Rp{{ number_format($product->price, 0, ',', '.') }}
                @if ($product->old_price && $product->old_price > $product->price)
                    <s style="font-size:.6em;color:#888;">Rp{{ number_format($product->old_price, 0, ',', '.') }}</s>
                @endif
            </p>

            @if ($product->stock > 0)
                <p class="hint">Stok tersisa: {{ $product->stock }}</p>

                @auth
                    <form method="POST" action="{{ route('cart.add', $product) }}">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" style="width:80px;">
                        <button type="submit" class="btn-buy">Tambah ke keranjang</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-buy">Login untuk membeli</a>
                @endauth
            @else
                <p class="field-error">Stok habis</p>
            @endif
        </aside>
    </div>

    @if ($related->count())
        <h3 class="items-title">Produk terkait</h3>
        <div class="cart-list">
            @foreach ($related as $r)
                <article class="cart-row simple">
                    <div class="cart-info">
                        <a href="{{ route('shop.product', $r) }}" class="cart-name">{{ $r->name }}</a>
                        <span class="cart-unit">Rp{{ number_format($r->price, 0, ',', '.') }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection