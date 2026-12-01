@extends('layouts.shop')

@section('title', config('app.name') . ' - Belanja produk kecantikan')

@section('content')

@if ($filtering)

    {{-- Mode cari / kategori / semua produk --}}
    <section class="container tabs-section">
        <h1 class="page-title">
            @if (request('q'))
                Hasil untuk &ldquo;{{ request('q') }}&rdquo;
            @elseif (request('kategori'))
                {{ $categories->firstWhere('id', (int) request('kategori'))?->name ?? 'Kategori' }}
            @else
                Semua produk
            @endif
        </h1>

        <div class="grid">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <p class="empty">Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="pager">
                @if ($products->onFirstPage())
                    <span class="disabled">‹ Sebelumnya</span>
                @else
                    <a href="{{ $products->previousPageUrl() }}">‹ Sebelumnya</a>
                @endif

                @if ($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}">Berikutnya ›</a>
                @else
                    <span class="disabled">Berikutnya ›</span>
                @endif
            </div>
        @endif
    </section>

@else

    {{-- Beranda --}}
    @if ($deals->count())
        <section class="deal-band">
            <div class="container">
                <h2 class="band-title">Sedang promo</h2>
                <div class="carousel-wrap">
                    <button class="arrow left" type="button" data-scroll="-1" aria-label="Geser kiri">‹</button>
                    <div class="carousel" id="deal-carousel">
                        @foreach ($deals as $product)
                            @include('partials.product-card', ['product' => $product])
                        @endforeach
                    </div>
                    <button class="arrow right" type="button" data-scroll="1" aria-label="Geser kanan">›</button>
                </div>
            </div>
        </section>
    @endif

    <section class="container tabs-section">
        <div class="tabs" role="tablist">
            @foreach ($tabs as $key => $tab)
                <button role="tab" class="tab {{ $loop->first ? 'active' : '' }}" data-tab="{{ $key }}">
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </div>

        @foreach ($tabs as $key => $tab)
            <div class="grid tab-panel" data-panel="{{ $key }}" {{ $loop->first ? '' : 'hidden' }}>
                @forelse ($tab['items'] as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <p class="empty">
                        {{ $key === 'promo' ? 'Belum ada produk promo saat ini.' : 'Belum ada produk. Tambahkan lewat panel admin.' }}
                    </p>
                @endforelse
            </div>
        @endforeach

        <div class="see-all">
            <a href="{{ route('shop.home', ['semua' => 1]) }}">Lihat semua produk</a>
        </div>
    </section>

@endif

@endsection