@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-rose-500 text-start text-base font-semibold text-rose-600 bg-rose-50 focus:outline-none focus:bg-rose-100 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-rose-500 hover:bg-rose-50 hover:border-rose-300 focus:outline-none focus:text-rose-500 focus:bg-rose-50 focus:border-rose-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>