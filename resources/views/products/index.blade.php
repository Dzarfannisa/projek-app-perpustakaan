<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Daftar Produk
            </h2>
            <a href="{{ route('products.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 p-6 shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-left text-sm text-gray-700 dark:text-gray-200">
                    <thead>
                        <tr class="border-b dark:border-gray-700">
                            <th class="py-2 pr-4">SKU</th>
                            <th class="py-2 px-4">Nama</th>
                            <th class="py-2 px-4">Kategori</th>
                            <th class="py-2 px-4">Harga</th>
                            <th class="py-2 px-4">Stok</th>
                            <th class="py-2 pl-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr class="border-b dark:border-gray-700">
                                <td class="py-2 pr-4">{{ $product->sku }}</td>
                                <td class="py-2 px-4">{{ $product->name }}</td>
                                <td class="py-2 px-4">{{ $product->category->name ?? '-' }}</td>
                                <td class="py-2 px-4">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="py-2 px-4">{{ $product->stock }}</td>
                                <td class="py-2 pl-4 flex items-center gap-2">
                                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center text-gray-500">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>