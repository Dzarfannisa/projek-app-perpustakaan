<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-extrabold">Pelanggan</h2>
            <a href="{{ route('customers.create') }}" class="bg-black text-white px-5 py-2 rounded-full text-sm font-semibold">+ Tambah</a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">Nama</th>
                    <th class="p-2 text-left">Telepon</th>
                    <th class="p-2 text-left">Alamat</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $c)
                    <tr class="border-t">
                        <td class="p-2">{{ $c->name }}</td>
                        <td class="p-2">{{ $c->phone ?? '-' }}</td>
                        <td class="p-2">{{ $c->address ?? '-' }}</td>
                        <td class="p-2 text-center">
                            <a href="{{ route('customers.edit', $c) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('customers.destroy', $c) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 ml-2">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada pelanggan</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $customers->links() }}</div>
    </div>
</x-app-layout>