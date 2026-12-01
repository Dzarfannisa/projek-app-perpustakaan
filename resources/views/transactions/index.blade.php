<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h2 class="text-2xl font-extrabold mb-4">Riwayat Transaksi</h2>

        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">Kode</th>
                    <th class="p-2 text-left">Tanggal</th>
                    <th class="p-2 text-left">Kasir</th>
                    <th class="p-2 text-left">Pelanggan</th>
                    <th class="p-2 text-right">Total</th>
                    <th class="p-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $t)
                    <tr class="border-t">
                        <td class="p-2">{{ $t->invoice_code }}</td>
                        <td class="p-2">{{ $t->transaction_date->format('d/m/Y H:i') }}</td>
                        <td class="p-2">{{ $t->user->name }}</td>
                        <td class="p-2">{{ $t->customer->name ?? 'Umum' }}</td>
                        <td class="p-2 text-right">Rp {{ number_format($t->total_amount, 0, ',', '.') }}</td>
                        <td class="p-2 text-center">
                            <a href="{{ route('transactions.show', $t) }}" class="text-blue-600">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $transactions->links() }}</div>
    </div>
</x-app-layout>