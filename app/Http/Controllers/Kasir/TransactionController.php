<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Tampilkan semua pesanan dan transaksi pelanggan.
     */
    public function index(Request $request): View
    {
        $query = Transaction::with(['customer', 'package'])->latest();

        if ($request->filled('status') && in_array($request->status, Transaction::STATUSES, true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status') && in_array($request->payment_status, Transaction::PAYMENT_STATUSES, true)) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('invoice_code', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $transactions = $query->paginate(10)->withQueryString();
        $statuses = Transaction::STATUSES;
        $paymentStatuses = Transaction::PAYMENT_STATUSES;

        return view('kasir.transactions.index', compact('transactions', 'statuses', 'paymentStatuses'));
    }

    /**
     * Tampilkan form kelola berat, status pengerjaan, dan pembayaran transaksi.
     */
    public function edit(Transaction $transaction): View
    {
        $transaction->load(['customer', 'package']);
        $statuses = Transaction::STATUSES;
        $paymentStatuses = Transaction::PAYMENT_STATUSES;

        return view('kasir.transactions.edit', compact('transaction', 'statuses', 'paymentStatuses'));
    }

    /**
     * Perbarui berat/jumlah cucian (hitung otomatis total_price), status cucian, dan pembayaran.
     */
    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'weight_or_qty' => ['nullable', 'numeric', 'min:0.1', 'max:9999'],
            'status' => ['required', Rule::in(Transaction::STATUSES)],
            'payment_status' => ['required', Rule::in(Transaction::PAYMENT_STATUSES)],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'weight_or_qty.numeric' => 'Berat atau jumlah cucian harus berupa angka.',
            'weight_or_qty.min' => 'Berat atau jumlah cucian minimal 0.1.',
            'weight_or_qty.max' => 'Berat atau jumlah cucian maksimal 9999.',
            'status.required' => 'Status pengerjaan wajib dipilih.',
            'status.in' => 'Status pengerjaan tidak valid.',
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'payment_status.in' => 'Status pembayaran tidak valid.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $weightOrQty = isset($validated['weight_or_qty']) && $validated['weight_or_qty'] !== ''
            ? (float) $validated['weight_or_qty']
            : null;

        if ($validated['payment_status'] === Transaction::PAYMENT_LUNAS && $weightOrQty === null) {
            return back()
                ->withInput()
                ->withErrors([
                    'weight_or_qty' => 'Masukkan berat atau jumlah cucian aktual sebelum menandai pembayaran Lunas.',
                ]);
        }

        $transaction->load('package');
        $totalPrice = $weightOrQty !== null
            ? (int) round($weightOrQty * $transaction->package->price)
            : 0;

        $transaction->update([
            'weight_or_qty' => $weightOrQty,
            'total_price' => $totalPrice,
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('kasir.transactions.index')
            ->with('success', "Transaksi {$transaction->invoice_code} berhasil diperbarui.");
    }

    /**
     * Hapus transaksi (hanya tersedia untuk kasir).
     */
    public function destroy(Transaction $transaction): RedirectResponse
    {
        $code = $transaction->invoice_code;
        $transaction->delete();

        return redirect()
            ->route('kasir.transactions.index')
            ->with('success', "Transaksi {$code} berhasil dihapus.");
    }
}
