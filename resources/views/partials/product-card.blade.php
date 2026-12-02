{{-- Butuh variabel $product (model Product) --}}
<a href="{{ route('shop.product', $product) }}" class="card">
    <div class="card-media">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <div class="card-placeholder" aria-hidden="true">{{ strtoupper(mb_substr($product->name, 0, 2)) }}</div>
        @endif
    </div>

    <div class="card-body">
        @if ($product->discount_percent)
            <span class="badge-discount">Hemat {{ $product->discount_percent }}%</span>
        @endif

        @if ($product->brand)
            <span class="brand">{{ $product->brand }}</span>
        @endif

        <h3 class="name">{{ $product->name }}</h3>

        <div class="price">
            <strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong>
            @if ($product->discount_percent)
                <s>Rp{{ number_format($product->old_price, 0, ',', '.') }}</s>
            @endif
        </div>

        @if ($product->stock <= 0)
            <span class="stock out">Stok habis</span>
        @elseif ($product->stock <= 5)
            <span class="stock low">Sisa {{ $product->stock }}</span>
        @else
            <span class="stock ok">Stok tersedia</span>
        @endif
    </div>
</a>