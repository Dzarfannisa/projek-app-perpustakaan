@extends('layouts.shop')

@section('title', 'Pesanan ' . $transaction->invoice_code . ' - ' . config('app.name'))

@section('content')
@php $t = $transaction; @endphp
<section class="container cart-page">
    <h1 class="page-title">Pesanan {{ $t->invoice_code }}</h1>
    <p><span class="status {{ $t->status }}">{{ $t->status_label }}</span></p>

    <div class="cart-layout order-layout">
        <div>
            @if (in_array($t->status, ['pending', 'review']))
                <div class="pay-card">
                    <h2>Bayar dengan QRIS</h2>
                    <p>Scan QR di bawah memakai aplikasi apa saja (GoPay, DANA, OVO, m-banking). Masukkan nominal <strong>persis</strong> seperti ini:</p>
                    <p class="pay-total">Rp{{ number_format($t->total_amount, 0, ',', '.') }}</p>

                    <img src="{{ asset('images/qris.png') }}" alt="QRIS pembayaran" class="qris">

                    <h3>Unggah bukti pembayaran</h3>

                    @if ($t->proof_url)
                        <p class="hint">Bukti sudah terkirim. Kamu bisa menggantinya kalau salah.</p>
                        <img src="{{ $t->proof_url }}" alt="Bukti pembayaran" class="proof-thumb">
                    @endif

                    <form method="POST" action="{{ route('orders.proof', $t) }}" enctype="multipart/form-data" class="proof-form">
                        @csrf
                        <input type="file" name="payment_proof" accept="image/png,image/jpeg,image/webp" required>
                        @error('payment_proof')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="btn-buy">
                            {{ $t->proof_url ? 'Ganti bukti' : 'Kirim bukti pembayaran' }}
                        </button>
                    </form>
                </div>
            @elseif ($t->status === 'paid')
                <div class="pay-card ok">
                    <h2>Pembayaran diterima</h2>
                    <p>Terima kasih! Pesananmu sedang disiapkan.</p>
                </div>
            @else
                <div class="pay-card">
                    <h2>Pesanan dibatalkan</h2>
                    <p>Pesanan ini sudah dibatalkan. Kamu bisa berbelanja lagi kapan saja.</p>
                </div>
            @endif

            <h3 class="items-title">Barang</h3>
            <div class="cart-list">
                @foreach ($t->details as $d)
                    <article class="cart-row simple">
                        <div class="cart-info">
                            <span class="cart-name">{{ $d->product->name ?? 'Produk dihapus' }}</span>
                            <span class="cart-unit">Rp{{ number_format($d->unit_price, 0, ',', '.') }} &times; {{ $d->quantity }}</span>
                        </div>
                        <div class="cart-sub">
                            <strong>Rp{{ number_format($d->subtotal, 0, ',', '.') }}</strong>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <aside class="cart-summary">
            <h2>Rincian</h2>
            <div class="sum-row">
                <span>Total</span>
                <strong>Rp{{ number_format($t->total_amount, 0, ',', '.') }}</strong>
            </div>
            <p class="detail-line"><span>Penerima</span>{{ $t->recipient_name }}</p>
            <p class="detail-line"><span>WhatsApp</span>{{ $t->recipient_phone }}</p>
            <p class="detail-line"><span>Alamat</span>{{ $t->shipping_address }}</p>
            <p class="detail-line"><span>Dibuat</span>{{ $t->created_at->format('d/m/Y H:i') }}</p>

            @if ($t->status === 'pending')
                <form method="POST" action="{{ route('orders.cancel', $t) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="link-btn danger">Batalkan pesanan</button>
                </form>
            @endif

            <a href="{{ route('orders.index') }}" class="hint-link">← Semua pesanan</a>
        </aside>
    </div>
</section>
@endsection