<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Kasir Toko') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style> body { font-family: 'Poppins', sans-serif; } </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-900 text-gray-600">    <div class="bg-black text-white text-center text-xs tracking-widest py-2 uppercase">
        Kasir Toko &bull; Point of Sale
    </div>

    <div class="min-h-screen">
        <div class="max-w-6xl mx-auto px-4 pt-6">
            @include('layouts.navigation')
        </div>

        <main class="max-w-6xl mx-auto px-4 py-6">
            <div class="bg-white rounded-3xl shadow-xl min-h-[60vh] overflow-hidden">
                @isset($header)
                    <div class="px-6 pt-6 text-2xl font-extrabold">{{ $header }}</div>
                @endisset

                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>