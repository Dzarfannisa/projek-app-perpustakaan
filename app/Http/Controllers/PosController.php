<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    public function index()
    {
        return view('pos.index', [
            'products' => Product::where('stock', '>', 0)
                ->orderBy('name')
                ->get(['id', 'sku', 'name', 'price', 'stock']),
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'paid_amount' => 'required|integer|min:0',
        ]);

        $transaction = DB::transaction(function () use ($request) {
            $total = 0;
            $rows = [];

            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak cukup (sisa {$product->stock}).",
                    ]);
                }

                $product->decrement('stock', $item['quantity']);

                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;

                $rows[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            if ($request->paid_amount < $total) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Uang bayar kurang dari total belanja.',
                ]);
            }

            $transaction = Transaction::create([
                'invoice_code' => 'INV-' . now()->format('YmdHis') . rand(100, 999),
                'user_id' => Auth::id(),
                'customer_id' => $request->customer_id,
                'total_amount' => $total,
                'paid_amount' => $request->paid_amount,
                'change_amount' => $request->paid_amount - $total,
                'transaction_date' => now(),
            ]);

            $transaction->details()->createMany($rows);

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', "Transaksi {$transaction->invoice_code} berhasil. Kembalian: Rp "
                . number_format($transaction->change_amount, 0, ',', '.'));
    }
}