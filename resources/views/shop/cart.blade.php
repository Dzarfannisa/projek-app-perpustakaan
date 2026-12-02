@extends('layouts.shop')

@section('title', 'Keranjang - ' . config('app.name'))

@section('content')
<section class="container cart-page">
    <h1 class="page-title">Keranjang belanja</h1>

    @if (count($items))
        <div class="cart-layout">
            <div class="cart-list">
                @foreach ($items as $item)
                    @php $p = $item['product']; @endphp
                    <article class="cart-row">
                        <a href="{{ route('shop.product', $p) }}" class="cart-thumb">
                            @if ($p->image_url)
                                <img src="{{ $p->image_url }}" alt="{{ $p->name }}">
                            @else
                                <div class="card-placeholder" aria-hidden="true">{{ strtoupper(mb_substr($p->name, 0, 2)) }}</div>
                            @endif
                        </a>

                        <div class="cart-info">
                            @if ($p->brand)
                                <span class="brand">{{ $p->brand }}</span>
                            @endif
                            <a href="{{ route('shop.product', $p) }}" class="cart-name">{{ $p->name }}</a>
                            <span class="cart-unit">Rp{{ number_format($p->price, 0, ',', '.') }}</span>

                            <form method="POST" action="{{ route('cart.update', $p) }}" class="cart-qty">
                                @csrf
                                @method('PATCH')
                                <label for="qty-{{ $p->id }}">Jumlah</label>
                                <input type="number" id="qty-{{ $p->id }}" name="quantity"
                                       value="{{ $item['quantity'] }}" min="0" max="{{ $p->stock }}">
                                <button type="submit" class="link-btn">Ubah</button>
                            </form>
                        </div>

                        <div class="cart-sub">
                            <strong>Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                            <form method="POST" action="{{ route('cart.remove', $p) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-btn danger">Hapus</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <aside class="cart-summary">
                <h2>Ringkasan</h2>
                <div class="sum-row">
                    <span>Total ({{ array_sum(array_column($items, 'quantity')) }} barang)</span>
                    <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
                </div>

                @if (\Illuminate\Support\Facades\Route::has('checkout.create'))
                    <a href="{{ route('checkout.create') }}" class="btn-buy block">Lanjut ke pembayaran</a>
                @else
                    <button class="btn-buy block" disabled>Pembayaran segera hadir</button>
                @endif

                <a href="{{ route('shop.home') }}" class="hint-link">← Lanjut belanja</a>
            </aside>
        </div>
    @else
        <div class="cart-empty">
            <p>Keranjang kamu masih kosong.</p>
            <a href="{{ route('shop.home') }}" class="btn-buy">Mulai belanja</a>
        </div>
    @endif
</section>
@endsection