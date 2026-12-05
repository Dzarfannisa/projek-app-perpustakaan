@extends('layouts.shop')

@section('title', $product->name . ' - ' . config('app.name'))

@section('content')
<section class="container cart-page">
    <p class="hint"><a href="{{ route('shop.home') }}">← Kembali belanja</a></p>

    @if (session('success'))
        <div class="alert-success" style="margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <p class="field-error">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <div class="field-error" style="margin-bottom: 12px;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="cart-layout order-layout">
        <div>
            @if ($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    style="max-width: 100%; border-radius: 16px; display: block;"
                    onerror="this.style.display='none';"
                >
            @endif
        </div>

        <aside class="cart-summary">
            @if ($product->brand)
                <p class="hint">{{ $product->brand }}</p>
            @endif

            <h1 class="page-title">{{ $product->name }}</h1>

            @if ($product->category?->name)
                <p class="hint">{{ $product->category->name }}</p>
            @endif

            <p class="pay-total">
                Rp{{ number_format($product->price, 0, ',', '.') }}
                @if ($product->old_price && $product->old_price > $product->price)
                    <s style="font-size: 0.6em; color: #888;">
                        Rp{{ number_format($product->old_price, 0, ',', '.') }}
                    </s>
                @endif
            </p>

            @if ($product->stock > 0)
                <p class="hint">Stok tersisa: {{ $product->stock }}</p>

                @auth
                    <form method="POST" action="{{ route('cart.add', $product) }}" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        @csrf
                        <label for="quantity" class="sr-only">Jumlah</label>
                        <input
                            id="quantity"
                            type="number"
                            name="quantity"
                            value="{{ old('quantity', 1) }}"
                            min="1"
                            max="{{ $product->stock }}"
                            required
                            style="width: 80px;"
                        >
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