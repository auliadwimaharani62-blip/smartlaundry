<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan operasional kasir.
     */
    public function index(): View
    {
        $stats = [
            'menunggu' => Transaction::where('status', Transaction::STATUS_MENUNGGU)->count(),
            'proses' => Transaction::where('status', Transaction::STATUS_PROSES)->count(),
            'siap' => Transaction::where('status', Transaction::STATUS_SIAP)->count(),
            'selesai' => Transaction::where('status', Transaction::STATUS_SELESAI)->count(),
            'revenue' => Transaction::where('payment_status', Transaction::PAYMENT_LUNAS)->sum('total_price'),
            'packages' => Package::count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
        ];

        $recentTransactions = Transaction::with(['customer', 'package'])
            ->latest()
            ->take(8)
            ->get();

        return view('kasir.dashboard', compact('stats', 'recentTransactions'));
    }
}
