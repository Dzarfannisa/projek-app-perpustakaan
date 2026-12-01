<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Produk
            </h2>
            <a href="{{ route('products.create') }}" class="px-4 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-full text-sm font-medium transition">
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="px-6">
            @if (session('success'))
                <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-gray-700">
                    <thead>
                        <tr class="border-b border-rose-100 text-gray-500">
                            <th class="py-2 pr-4">Gambar</th>
                            <th class="py-2 px-4">SKU</th>
                            <th class="py-2 px-4">Nama</th>
                            <th class="py-2 px-4">Kategori</th>
                            <th class="py-2 px-4">Harga</th>
                            <th class="py-2 px-4">Stok</th>
                            <th class="py-2 pl-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr class="border-b border-rose-50 hover:bg-rose-50/40">
                                <td class="py-3 pr-4">
                                    @if ($product->image_url)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                             class="h-14 w-14 rounded-xl object-cover border border-rose-100">
                                    @else
                                        <div class="h-14 w-14 rounded-xl bg-rose-50 text-rose-300 grid place-items-center font-bold">
                                            {{ strtoupper(substr($product->name, 0, 2)) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-2 px-4">{{ $product->sku }}</td>
                                <td class="py-2 px-4">
                                    @if ($product->brand)
                                        <div class="text-xs font-semibold text-rose-500">{{ $product->brand }}</div>
                                    @endif
                                    <div class="font-medium text-gray-800">{{ $product->name }}</div>
                                </td>
                                <td class="py-2 px-4">{{ $product->category->name ?? '-' }}</td>
                                <td class="py-2 px-4">
                                    <div class="font-medium">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                    @if ($product->discount_percent)
                                        <div class="text-xs">
                                            <s class="text-gray-400">Rp {{ number_format($product->old_price, 0, ',', '.') }}</s>
                                            <span class="ml-1 rounded-full bg-rose-500 px-2 py-0.5 text-white">-{{ $product->discount_percent }}%</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-2 px-4">
                                    @if ($product->stock > 0)
                                        {{ $product->stock }}
                                    @else
                                        <span class="text-red-500 font-medium">Habis</span>
                                    @endif
                                </td>
                                <td class="py-2 pl-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('products.edit', $product) }}" class="text-rose-600 hover:underline">Edit</a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-500 hover:text-red-500 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-gray-500">
                                    Belum ada produk. Klik "Tambah Produk" untuk mulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>