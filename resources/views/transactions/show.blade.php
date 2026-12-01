<x-app-layout>
    <div class="max-w-md mx-auto p-6">
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <h2 class="text-center text-xl font-extrabold">STRUK PEMBELIAN</h2>
        <p class="text-center text-sm text-gray-600 mb-4">
            {{ $transaction->invoice_code }}<br>
            {{ $transaction->transaction_date->format('d/m/Y H:i') }}
        </p>

        <p class="text-sm mb-2">
            Kasir: {{ $transaction->user->name }}<br>
            Pelanggan: {{ $transaction->customer->name ?? 'Umum' }}
        </p>

        <hr class="my-2">

        @foreach ($transaction->details as $d)
            <div class="flex justify-between text-sm">
                <span>{{ $d->product->name }} x{{ $d->quantity }}</span>
                <span>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach

        <hr class="my-2">

        <div class="flex justify-between font-bold">
            <span>Total</span>
            <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Bayar</span>
            <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Kembalian</span>
            <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('pos.index') }}" class="bg-black text-white px-6 py-2 rounded-full text-sm font-semibold">Transaksi baru</a>
        </div>
    </div>
</x-app-layout>