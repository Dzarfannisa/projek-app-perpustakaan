<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between mb-4">
<h2 class="text-3xl font-extrabold ...">            <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <table class="w-full border bg-white">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">Nama</th>
                    <th class="p-2 text-left">Deskripsi</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $c)
                    <tr class="border-t">
                        <td class="p-2">{{ $c->name }}</td>
                        <td class="p-2">{{ $c->description ?? '-' }}</td>
                        <td class="p-2 text-center">
                            <a href="{{ route('categories.edit', $c) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('categories.destroy', $c) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 ml-2">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-4 text-center text-gray-500">Belum ada kategori</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $categories->links() }}</div>
    </div>
</x-app-layout>