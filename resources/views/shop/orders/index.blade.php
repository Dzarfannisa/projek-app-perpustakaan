@extends('layouts.shop')

@section('title', 'Pesanan saya - ' . config('app.name'))

@section('content')
<section class="container cart-page">
    <h1 class="page-title">Pesanan saya</h1>

    @forelse ($orders as $order)
        <a href="{{ route('orders.show', $order) }}" class="order-card">
            <div>
                <strong>{{ $order->invoice_code }}</strong>
                <span class="cart-unit">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <span class="status {{ $order->status }}">{{ $order->status_label }}</span>
            <strong class="order-total">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong>
        </a>
    @empty
        <div class="cart-empty">
            <p>Kamu belum punya pesanan.</p>
            <a href="{{ route('shop.home') }}" class="btn-buy">Mulai belanja</a>
        </div>
    @endforelse

    @if ($orders->hasPages())
        <div class="pager">
            @if ($orders->onFirstPage())
                <span class="disabled">‹ Sebelumnya</span>
            @else
                <a href="{{ $orders->previousPageUrl() }}">‹ Sebelumnya</a>
            @endif

            @if ($orders->hasMorePages())
                <a href="{{ $orders->nextPageUrl() }}">Berikutnya ›</a>
            @else
                <span class="disabled">Berikutnya ›</span>
            @endif
        </div>
    @endif
</section>
@endsection