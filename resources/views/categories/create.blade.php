<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h2 class="text-2xl font-extrabold mb-4">Tambah Produk</h2>
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            @include('products._form')
        </form>
    </div>
</x-app-layout>