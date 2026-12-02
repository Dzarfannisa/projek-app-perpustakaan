@extends('layouts.shop')

@section('title', 'Checkout - ' . config('app.name'))

@section('content')
<section class="container cart-page">
    <h1 class="page-title">Checkout</h1>

    @if ($errors->any())
        <div class="form-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="cart-layout">
        <form method="POST" action="{{ route('checkout.store') }}" class="form-card">
            @csrf
            <h2>Data penerima</h2>

            <label for="recipient_name">Nama penerima</label>
            <input type="text" id="recipient_name" name="recipient_name"
                   value="{{ old('recipient_name', auth()->user()->name) }}" required>

            <label for="recipient_phone">Nomor WhatsApp</label>
            <input type="text" id="recipient_phone" name="recipient_phone"
                   value="{{ old('recipient_phone') }}" placeholder="08xxxxxxxxxx" required>

            <label for="shipping_address">Alamat lengkap</label>
            <textarea id="shipping_address" name="shipping_address" rows="4" required>{{ old('shipping_address') }}</textarea>

            <button type="submit" class="btn-buy block">Buat pesanan</button>
        </form>

        <aside class="cart-summary">
            <h2>Pesananmu</h2>
            @foreach ($items as $item)
                <div class="sum-line">
                    <span>{{ $item['product']->name }} &times; {{ $item['quantity'] }}</span>
                    <span>Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                </div>
            @endforeach

            <div class="sum-row">
                <span>Total</span>
                <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
            </div>
            <p class="hint">Pembayaran lewat QRIS di langkah berikutnya.</p>
        </aside>
    </div>
</section>
@endsection