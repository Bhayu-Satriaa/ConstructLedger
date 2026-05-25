<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\ReceiptOcrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::latest()->paginate(15);
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request, ReceiptOcrService $ocr)
    {
        $validated = $request->validate([
            'type' => 'nullable|in:income,expense',
            'amount' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'date' => 'nullable|date',
            'note_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('note_image')) {
            $validated['note_image'] = $request->file('note_image')->store('notes', 'public');
        }

        $validated['type'] ??= 'expense';
        $validated['amount'] ??= 0;
        $validated['description'] ??= '';
        $validated['date'] ??= now()->format('Y-m-d');

        $transaction = Transaction::create($validated);

        if ($transaction->note_image) {
            try {
                $fullPath = Storage::disk('public')->path($transaction->note_image);
                $result = $ocr->analyze($fullPath);

                if ($result['success']) {
                    $data = $result['data'];
                    $update = [];
                    if ($data['type']) $update['type'] = $data['type'];
                    if ($data['amount'] !== null) $update['amount'] = $data['amount'];
                    if ($data['description']) $update['description'] = $data['description'];
                    if ($data['date']) $update['date'] = $data['date'];
                    $update['ocr_data'] = $data;
                    $update['ocr_processed_at'] = now();
                    $transaction->update($update);
                } else {
                    $transaction->update(['ocr_data' => null, 'ocr_processed_at' => now()]);
                    Log::error("OCR gagal: {$result['error']}");
                }
            } catch (\Throwable $e) {
                $transaction->update(['ocr_data' => null, 'ocr_processed_at' => now()]);
                Log::error("OCR inline error: {$e->getMessage()}");
            }
        }

        return redirect()->route('transactions.edit', $transaction)
            ->with('success', 'Transaksi berhasil ditambahkan. Data dari nota sudah dibaca.');
    }

    public function show(Transaction $transaction)
    {
        return redirect()->route('transactions.index');
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
            'date' => 'required|date',
            'note_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('note_image')) {
            $validated['note_image'] = $request->file('note_image')->store('notes', 'public');
        }

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function dashboard()
    {
        $income = Transaction::where('type', 'income')
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');

        $expense = Transaction::where('type', 'expense')
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');

        $recent = Transaction::latest()->take(10)->get();

        return view('dashboard', compact('income', 'expense', 'recent'));
    }

    public function monthly(Request $request)
    {
        $month = $request->query('month', now()->month);
        $year = $request->query('year', now()->year);

        $transactions = Transaction::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', 'desc')
            ->get();

        $income = $transactions->where('type', 'income')->sum('amount');
        $expense = $transactions->where('type', 'expense')->sum('amount');

        return view('monthly', compact('transactions', 'income', 'expense', 'month', 'year'));
    }
}
