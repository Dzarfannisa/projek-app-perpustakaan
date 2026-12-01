<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl px-6">
            <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('products._form')

                <div class="mt-6 flex items-center gap-3">
                    <button type="submit" class="px-5 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-full text-sm font-medium transition">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('products.index') }}" class="text-sm text-gray-500 hover:text-rose-600 hover:underline">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>