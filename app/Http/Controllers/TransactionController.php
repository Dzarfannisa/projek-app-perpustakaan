<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'customer'])
            ->latest('transaction_date')
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['details.product', 'user', 'customer']);

        return view('transactions.show', compact('transaction'));
    }

    public function report()
    {
        $daily = Transaction::select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy(DB::raw('DATE(transaction_date)'))
            ->orderByDesc('date')
            ->get();

        return view('transactions.report', compact('daily'));
    }
}