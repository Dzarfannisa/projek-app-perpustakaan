<div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        {{ __('Dashboard') }}
    </x-nav-link>

    <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
        Kategori
    </x-nav-link>

    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
        Produk
    </x-nav-link>

    <x-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')">
        Pelanggan
    </x-nav-link>

    <x-nav-link :href="route('pos.index')" :active="request()->routeIs('pos.*')">
        Kasir
    </x-nav-link>

    <x-nav-link :href="route('transactions.index')" :active="request()->routeIs('transactions.index') || request()->routeIs('transactions.show')">
        Riwayat
    </x-nav-link>

    <x-nav-link :href="route('transactions.report')" :active="request()->routeIs('transactions.report')">
        Laporan
    </x-nav-link>
</div>