<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h2 class="text-2xl font-extrabold mb-4">Tambah Pelanggan</h2>
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf
            @include('customers._form')
        </form>
    </div>
</x-app-layout>