<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create()
    {
        [$items, $total] = $this->cartItems();

        if (! count($items)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('shop.checkout', [
            'items'      => $items,
            'total'      => $total,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        /** @var User|null $user */
        $user = $request->user();

        $data = $request->validate([
            'recipient_name'   => 'required|string|max:100',
            'recipient_phone'  => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
        ]);

        $cart = session('cart', []);

        if (! $cart) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $transaction = DB::transaction(function () use ($cart, $data, $user) {
            $total = 0;
            $rows = [];

            foreach ($cart as $productId => $qty) {
                $product = Product::lockForUpdate()->find($productId);

                if (! $product || $product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok ' . ($product->name ?? 'salah satu produk') . ' tidak cukup. Cek lagi keranjangmu.',
                    ]);
                }

                $product->decrement('stock', $qty);

                $subtotal = $product->price * $qty;
                $total += $subtotal;

                $rows[] = [
                    'product_id' => $product->id,
                    'quantity'   => $qty,
                    'unit_price' => $product->price,
                    'subtotal'   => $subtotal,
                ];
            }

            $transaction = Transaction::create([
                'invoice_code'     => 'ONL-' . now()->format('YmdHis') . rand(100, 999),
                'source'           => 'online',
                'status'           => 'pending',
                'user_id'          => $user?->id,
                'customer_id'      => null,
                'total_amount'     => $total,
                'paid_amount'      => 0,
                'change_amount'    => 0,
                'transaction_date' => now(),
                'recipient_name'   => $data['recipient_name'],
                'recipient_phone'  => $data['recipient_phone'],
                'shipping_address' => $data['shipping_address'],
            ]);

            $transaction->details()->createMany($rows);

            return $transaction;
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $transaction)
            ->with('success', 'Pesanan dibuat. Silakan bayar lewat QRIS lalu unggah bukti pembayaran.');
    }

    private function cartItems(): array
    {
        $cart = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $id => $qty) {
            $product = $products->get($id);

            if (! $product || $product->stock < 1) {
                continue;
            }

            $qty = min((int) $qty, $product->stock);
            $subtotal = $product->price * $qty;
            $total += $subtotal;

            $items[] = ['product' => $product, 'quantity' => $qty, 'subtotal' => $subtotal];
        }

        return [$items, $total];
    }
}