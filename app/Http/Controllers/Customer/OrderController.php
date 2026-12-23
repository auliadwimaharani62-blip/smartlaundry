<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Tampilkan portal pelanggan: form buat pesanan dan riwayat pesanan pribadi.
     */
    public function index(): View
    {
        $user = Auth::user();
        $packages = Package::orderBy('name')->get();
        $transactions = Transaction::with('package')
            ->where('customer_id', $user->id)
            ->latest()
            ->get();

        $stats = [
            'total_orders' => $transactions->count(),
            'active_orders' => $transactions->where('status', '!=', Transaction::STATUS_SELESAI)->count(),
            'ready_orders' => $transactions->where('status', Transaction::STATUS_SIAP)->count(),
            'unpaid_total' => $transactions
                ->where('payment_status', Transaction::PAYMENT_BELUM)
                ->sum('total_price'),
        ];

        return view('pelanggan.dashboard', compact('user', 'packages', 'transactions', 'stats'));
    }

    /**
     * Simpan pesanan laundry baru dari pelanggan.
     */
    public function store(Request $request): RedirectResponse
    {
        $isPickup = $request->boolean('is_pickup');

        $rules = [
            'package_id' => ['required', 'exists:packages,id'],
            'pickup_address' => $isPickup
                ? ['required', 'string', 'max:500']
                : ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];

        $messages = [
            'package_id.required' => 'Silakan pilih paket laundry terlebih dahulu.',
            'package_id.exists' => 'Paket laundry yang dipilih tidak ditemukan.',
            'pickup_address.required' => 'Alamat penjemputan wajib diisi jika memilih layanan antar-jemput.',
            'pickup_address.max' => 'Alamat penjemputan maksimal 500 karakter.',
            'notes.max' => 'Catatan tambahan maksimal 500 karakter.',
        ];

        $validated = $request->validate($rules, $messages);

        $transaction = Transaction::create([
            'invoice_code' => Transaction::generateInvoiceCode(),
            'customer_id' => Auth::id(),
            'package_id' => $validated['package_id'],
            'weight_or_qty' => null,
            'total_price' => 0,
            'is_pickup' => $isPickup,
            'pickup_address' => $isPickup ? $validated['pickup_address'] : null,
            'notes' => $validated['notes'] ?? null,
            'status' => Transaction::STATUS_MENUNGGU,
            'payment_status' => Transaction::PAYMENT_BELUM,
        ]);

        return redirect()
            ->route('pelanggan.dashboard')
            ->with('success', "Pesanan berhasil dikirim! Kode Nota Anda: {$transaction->invoice_code}.");
    }
}
