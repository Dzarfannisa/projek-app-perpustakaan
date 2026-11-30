<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
<h2 class="text-3xl font-extrabold ...">        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('categories._form')
        </form>
    </div>
</x-app-layout>