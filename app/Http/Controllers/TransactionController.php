<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // GET semua transaksi milik user yang login
    public function index(Request $request)
    {
        $transactions = $request->user()
            ->transactions()
            ->orderBy('date', 'desc')
            ->get();

        return response()->json($transactions);
    }

    // POST buat transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'type'     => 'required|in:income,expense',
            'title'    => 'required|string',
            'amount'   => 'required|numeric|min:0',
            'category' => 'required|string',
            'date'     => 'required|date',
            'note'     => 'nullable|string',
        ]);

        $transaction = $request->user()->transactions()->create($request->all());

        return response()->json($transaction, 201);
    }

    // PUT update transaksi
    public function update(Request $request, Transaction $transaction)
    {
        // Pastikan hanya pemiliknya yang bisa edit
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $transaction->update($request->all());

        return response()->json($transaction);
    }

    // DELETE hapus transaksi
    public function destroy(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $transaction->delete();

        return response()->json(['message' => 'Transaksi dihapus']);
    }

    public function show (Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json(['mesasage' => 'Forbidden'], 403);
        }
        return response()->json($transaction);
    }
}