@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        @foreach ($errors->all() as $e)
            <div>{{ $e }}</div>
        @endforeach
    </div>
@endif

<div class="mb-4">
    <label class="block mb-1 text-sm font-semibold">Kategori</label>
    <select name="category_id" class="border rounded p-2 w-full">
        @foreach ($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? '') == $c->id)>
                {{ $c->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label class="block mb-1 text-sm font-semibold">SKU (kode unik)</label>
    <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="border rounded p-2 w-full">
</div>

<div class="mb-4">
    <label class="block mb-1 text-sm font-semibold">Nama Produk</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" class="border rounded p-2 w-full">
</div>

<div class="mb-4">
    <label class="block mb-1 text-sm font-semibold">Harga (Rp)</label>
    <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" class="border rounded p-2 w-full">
</div>

<div class="mb-4">
    <label class="block mb-1 text-sm font-semibold">Stok</label>
    <input type="number" name="stock" value="{{ old('stock', $product->stock ?? '') }}" class="border rounded p-2 w-full">
</div>

<div class="flex items-center">
    <button class="bg-black text-white px-6 py-2 rounded-full font-semibold">Simpan</button>
    <a href="{{ route('products.index') }}" class="ml-3 text-sm text-gray-600">Batal</a>
</div>