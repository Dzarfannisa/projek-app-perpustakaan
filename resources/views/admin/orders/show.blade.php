<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan {{ $transaction->invoice_code }}</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-500 hover:text-rose-600 hover:underline">← Semua pesanan</a>
        </div>
    </x-slot>

    @php
        $t = $transaction;
        $badge = [
            'pending'   => 'bg-amber-100 text-amber-800',
            'review'    => 'bg-blue-100 text-blue-800',
            'paid'      => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-gray-100 text-gray-500',
        ];
    @endphp

    <div class="py-8 px-6">
        @if (session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 text-sm">{{ session('error') }}</div>
        @endif

        <div class="grid gap-8 md:grid-cols-2">
            <div>
                <p class="mb-4">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badge[$t->status] ?? '' }}">{{ $t->status_label }}</span>
                </p>

                <dl class="text-sm space-y-2 mb-6">
                    <div class="flex gap-4"><dt class="w-28 text-gray-500">Penerima</dt><dd>{{ $t->recipient_name }}</dd></div>
                    <div class="flex gap-4"><dt class="w-28 text-gray-500">WhatsApp</dt><dd>{{ $t->recipient_phone }}</dd></div>
                    <div class="flex gap-4"><dt class="w-28 text-gray-500">Alamat</dt><dd>{{ $t->shipping_address }}</dd></div>
                    <div class="flex gap-4"><dt class="w-28 text-gray-500">Akun</dt><dd>{{ $t->user->email ?? '-' }}</dd></div>
                    <div class="flex gap-4"><dt class="w-28 text-gray-500">Dibuat</dt><dd>{{ $t->created_at->format('d/m/Y H:i') }}</dd></div>
                </dl>

                <table class="min-w-full text-left text-sm text-gray-700 mb-6">
                    <thead>
                        <tr class="border-b border-rose-100 text-gray-500">
                            <th class="py-2 pr-4">Produk</th>
                            <th class="py-2 px-4">Qty</th>
                            <th class="py-2 pl-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($t->details as $d)
                            <tr class="border-b border-rose-50">
                                <td class="py-2 pr-4">{{ $d->product->name ?? 'Produk dihapus' }}</td>
                                <td class="py-2 px-4">{{ $d->quantity }}</td>
                                <td class="py-2 pl-4 text-right">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="2" class="py-3 pr-4 font-semibold text-right">Total</td>
                            <td class="py-3 pl-4 text-right font-semibold text-rose-600">Rp {{ number_format($t->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

                @if (in_array($t->status, ['pending', 'review']))
                    <div class="flex flex-wrap gap-3">
                        <form method="POST" action="{{ route('admin.orders.confirm', $t) }}" onsubmit="return confirm('Konfirmasi pesanan ini sudah dibayar?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-5 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-full text-sm font-medium transition">
                                Konfirmasi lunas
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.orders.cancel', $t) }}" onsubmit="return confirm('Batalkan pesanan dan kembalikan stok?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-5 py-2 border border-gray-300 text-gray-600 hover:text-red-600 hover:border-red-300 rounded-full text-sm font-medium transition">
                                Batalkan
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <div>
                <h3 class="font-semibold text-gray-800 mb-3">Bukti pembayaran</h3>
                @if ($t->proof_url)
                    <a href="{{ $t->proof_url }}" target="_blank" rel="noopener">
                        <img src="{{ $t->proof_url }}" alt="Bukti pembayaran"
                             class="max-h-[28rem] rounded-xl border border-rose-100 object-contain">
                    </a>
                @else
                    <p class="text-sm text-gray-500">Pelanggan belum mengunggah bukti.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>