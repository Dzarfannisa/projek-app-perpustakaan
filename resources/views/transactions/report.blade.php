<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h2 class="text-2xl font-extrabold mb-4">Laporan Penjualan Harian</h2>

        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">Tanggal</th>
                    <th class="p-2 text-center">Jumlah Transaksi</th>
                    <th class="p-2 text-right">Omzet</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daily as $d)
                    <tr class="border-t">
                        <td class="p-2">{{ \Carbon\Carbon::parse($d->date)->format('d/m/Y') }}</td>
                        <td class="p-2 text-center">{{ $d->total_transactions }}</td>
                        <td class="p-2 text-right">Rp {{ number_format($d->revenue, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-4 text-center text-gray-500">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>