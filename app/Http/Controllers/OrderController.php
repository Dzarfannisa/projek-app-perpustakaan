<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        /** @var User|null $user */
        $user = $request->user();

        $orders = Transaction::where('source', 'online')
            ->where('user_id', $user?->id)
            ->latest()
            ->paginate(10);

        return view('shop.orders.index', [
            'orders'     => $orders,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, Transaction $transaction)
    {
        $this->own($request, $transaction);
        $transaction->load('details.product');

        return view('shop.orders.show', [
            'transaction' => $transaction,
            'categories'  => Category::orderBy('name')->get(),
        ]);
    }

    public function uploadProof(Request $request, Transaction $transaction)
    {
        $this->own($request, $transaction);

        if (! in_array($transaction->status, ['pending', 'review'])) {
            return back()->with('error', 'Pesanan ini tidak bisa menerima bukti bayar lagi.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        if ($transaction->payment_proof) {
            Storage::disk('public')->delete($transaction->payment_proof);
        }

        $transaction->update([
            'payment_proof' => $request->file('payment_proof')->store('payment-proofs', 'public'),
            'status'        => 'review',
        ]);

        return back()->with('success', 'Bukti pembayaran terkirim. Admin akan memverifikasi pesananmu.');
    }

    public function cancel(Request $request, Transaction $transaction)
    {
        $this->own($request, $transaction);

        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Pesanan yang sudah diproses tidak bisa dibatalkan.');
        }

        $transaction->cancelAndRestock();

        return redirect()->route('orders.index')->with('success', 'Pesanan dibatalkan.');
    }

    // Pelanggan hanya boleh membuka pesanan miliknya sendiri
    private function own(Request $request, Transaction $transaction): void
    {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $transaction->source === 'online' && $transaction->user_id === $user?->id,
            404
        );
    }
}