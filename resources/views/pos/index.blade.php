<x-app-layout>
    <div class="max-w-4xl mx-auto p-6" x-data="pos()">
        <h2 class="text-2xl font-extrabold mb-4">Kasir</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                @foreach ($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        <div class="flex gap-2 mb-4">
            <select x-model="selected" class="border rounded p-2 flex-1">
                <option value="">-- Pilih produk --</option>
                <template x-for="p in products" :key="p.id">
                    <option :value="p.id" x-text="p.name + ' - ' + rp(p.price) + ' (stok ' + p.stock + ')'"></option>
                </template>
            </select>
            <button type="button" @click="add()" class="bg-black text-white px-5 rounded-full font-semibold">Tambah</button>
        </div>

        <form method="POST" action="{{ route('pos.store') }}">
            @csrf

            <table class="w-full mb-4 border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 text-left">Produk</th>
                        <th class="p-2 text-right">Harga</th>
                        <th class="p-2 text-center">Jumlah</th>
                        <th class="p-2 text-right">Subtotal</th>
                        <th class="p-2"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(item, i) in cart" :key="item.id">
                        <tr class="border-t">
                            <td class="p-2" x-text="item.name"></td>
                            <td class="p-2 text-right" x-text="rp(item.price)"></td>
                            <td class="p-2 text-center">
                                <input type="number" min="1" :max="item.stock" x-model.number="item.quantity"
                                       class="w-20 border rounded p-1 text-center">
                                <input type="hidden" :name="`items[${i}][product_id]`" :value="item.id">
                                <input type="hidden" :name="`items[${i}][quantity]`" :value="item.quantity">
                            </td>
                            <td class="p-2 text-right" x-text="rp(item.price * item.quantity)"></td>
                            <td class="p-2 text-center">
                                <button type="button" @click="remove(i)" class="text-red-600">Hapus</button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="cart.length === 0">
                        <td colspan="5" class="p-4 text-center text-gray-500">Keranjang masih kosong</td>
                    </tr>
                </tbody>
            </table>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block mb-1 text-sm font-semibold">Pelanggan (opsional)</label>
                    <select name="customer_id" class="border rounded p-2 w-full">
                        <option value="">Umum</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="text-right">
                    <div class="text-lg">Total: <b x-text="rp(total)"></b></div>
                    <input type="number" name="paid_amount" x-model.number="paid" placeholder="Uang bayar"
                           class="border rounded p-2 mt-2 w-full text-right">
                    <div class="mt-1">Kembalian: <b x-text="rp(change > 0 ? change : 0)"></b></div>
                </div>
            </div>

            <button type="submit"
                    class="mt-6 bg-black text-white px-8 py-2 rounded-full font-semibold disabled:opacity-40"
                    :disabled="cart.length === 0 || Number(paid || 0) < total">
                Bayar
            </button>
        </form>
    </div>

    <script>
        function pos() {
            return {
products: JSON.parse('{!! addslashes(json_encode($products)) !!}'),                cart: [],
                selected: '',
                paid: 0,

                add() {
                    if (!this.selected) return;
                    const p = this.products.find(x => x.id == this.selected);
                    if (!p) return;

                    const existing = this.cart.find(x => x.id == p.id);
                    if (existing) {
                        if (existing.quantity < p.stock) existing.quantity++;
                    } else {
                        this.cart.push({ id: p.id, name: p.name, price: p.price, quantity: 1, stock: p.stock });
                    }
                    this.selected = '';
                },
                remove(i) {
                    this.cart.splice(i, 1);
                },
                get total() {
                    return this.cart.reduce((s, i) => s + i.price * i.quantity, 0);
                },
                get change() {
                    return Number(this.paid || 0) - this.total;
                },
                rp(n) {
                    return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
                },
            };
        }
    </script>
</x-app-layout>