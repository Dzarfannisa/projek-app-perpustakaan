<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Transaction::with('user')
            ->where('source', 'online')
            ->when(request('status'), fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $needsReview = Transaction::where('source', 'online')->where('status', 'review')->count();

        return view('admin.orders.index', compact('orders', 'needsReview'));
    }

    public function show(Transaction $transaction)
    {
        $this->online($transaction);
        $transaction->load('details.product', 'user');

        return view('admin.orders.show', ['transaction' => $transaction]);
    }

    public function confirm(Transaction $transaction)
    {
        $this->online($transaction);

        if (! in_array($transaction->status, ['pending', 'review'])) {
            return back()->with('error', 'Pesanan ini sudah diproses.');
        }

        $transaction->update([
            'status'           => 'paid',
            'paid_amount'      => $transaction->total_amount,
            'change_amount'    => 0,
            'transaction_date' => now(),
        ]);

        return back()->with('success', "Pesanan {$transaction->invoice_code} dikonfirmasi lunas.");
    }

    public function cancel(Transaction $transaction)
    {
        $this->online($transaction);

        if (! $transaction->cancelAndRestock()) {
            return back()->with('error', 'Pesanan ini sudah diproses dan tidak bisa dibatalkan.');
        }

        return back()->with('success', "Pesanan {$transaction->invoice_code} dibatalkan, stok dikembalikan.");
    }

    private function online(Transaction $transaction): void
    {
        abort_unless($transaction->source === 'online', 404);
    }
}