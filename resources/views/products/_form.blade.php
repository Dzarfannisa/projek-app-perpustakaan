@php
    $product = $product ?? null;
    $label = 'block text-sm font-medium text-gray-700';
    $input = 'mt-1 block w-full rounded-md border-gray-300 focus:border-rose-400 focus:ring-rose-300';
@endphp

<div class="space-y-4">
    <div>
        <label for="category_id" class="{{ $label }}">Kategori</label>
        <select name="category_id" id="category_id" class="{{ $input }}">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sku" class="{{ $label }}">SKU</label>
        <input type="text" name="sku" id="sku" value="{{ old('sku', $product?->sku) }}" class="{{ $input }}">
        @error('sku')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="name" class="{{ $label }}">Nama Produk</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product?->name) }}" class="{{ $input }}">
            @error('name')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="brand" class="{{ $label }}">Brand <span class="text-gray-400 font-normal">(opsional)</span></label>
            <input type="text" name="brand" id="brand" value="{{ old('brand', $product?->brand) }}" class="{{ $input }}">
            @error('brand')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="price" class="{{ $label }}">Harga jual</label>
            <input type="number" name="price" id="price" min="0" value="{{ old('price', $product?->price) }}" class="{{ $input }}">
            @error('price')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="old_price" class="{{ $label }}">Harga coret <span class="text-gray-400 font-normal">(opsional)</span></label>
            <input type="number" name="old_price" id="old_price" min="0" value="{{ old('old_price', $product?->old_price) }}" class="{{ $input }}">
            <p class="mt-1 text-xs text-gray-500">Isi kalau produk sedang diskon. Harus lebih besar dari harga jual.</p>
            @error('old_price')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="stock" class="{{ $label }}">Stok</label>
        <input type="number" name="stock" id="stock" min="0" value="{{ old('stock', $product?->stock ?? 0) }}" class="{{ $input }}">
        @error('stock')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="{{ $label }}">Gambar produk <span class="text-gray-400 font-normal">(opsional)</span></label>

        @if ($product?->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                 class="mt-2 h-28 w-28 rounded-xl object-cover border border-rose-100">
            <p class="mt-1 text-xs text-gray-500">Pilih file baru kalau mau mengganti gambar ini.</p>
        @endif

        <input type="file" name="image" id="image" accept="image/png,image/jpeg,image/webp"
               class="mt-2 block w-full text-sm text-gray-600 file:mr-4 file:rounded-full file:border-0 file:bg-rose-50 file:px-4 file:py-2 file:text-rose-600 hover:file:bg-rose-100">
        <p class="mt-1 text-xs text-gray-500">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
        @error('image')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>
</div>