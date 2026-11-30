@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        @foreach ($errors->all() as $e)
            <div>{{ $e }}</div>
        @endforeach
    </div>
@endif

<div class="mb-4">
    <label class="block mb-1 text-sm font-semibold">Nama</label>
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}"
           class="border rounded p-2 w-full">
</div>

<div class="mb-4">
    <label class="block mb-1 text-sm font-semibold">Deskripsi (opsional)</label>
    <textarea name="description" rows="3" class="border rounded p-2 w-full">{{ old('description', $category->description ?? '') }}</textarea>
</div>

<div class="flex items-center">
    <button class="bg-black text-white px-6 py-2 rounded-full font-semibold">Simpan</button>
    <a href="{{ route('categories.index') }}" class="ml-3 text-sm text-gray-600">Batal</a>
</div>