<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-extrabold">Produk</h2>
            <a href="{{ route('products.create') }}" class="bg-black text-white px-5 py-2 rounded-full text-sm font-semibold">+ Tambah</a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">SKU</th>
                    <th class="p-2 text-left">Nama</th>
                    <th class="p-2 text-left">Kategori</th>
                    <th class="p-2 text-right">Harga</th>
                    <th class="p-2 text-right">Stok</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                    <tr class="border-t">
                        <td class="p-2">{{ $p->sku }}</td>
                        <td class="p-2">{{ $p->name }}</td>
                        <td class="p-2">{{ $p->category->name }}</td>
                        <td class="p-2 text-right">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        <td class="p-2 text-right">{{ $p->stock }}</td>
                        <td class="p-2 text-center">
                            <a href="{{ route('products.edit', $p) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('products.destroy', $p) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 ml-2">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada produk</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $products->links() }}</div>
    </div>
</x-app-layout>