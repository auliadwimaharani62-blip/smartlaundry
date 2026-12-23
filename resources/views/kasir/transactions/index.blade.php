@extends('layouts.app')

@section('title', 'Kelola Pesanan & Transaksi')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Kelola Pesanan &amp; Transaksi</h3>
            <p class="text-muted mb-0">Input berat cucian aktual, ubah status pengerjaan, dan konfirmasi pembayaran pelanggan.</p>
        </div>
        <a href="{{ route('kasir.dashboard') }}" class="btn btn-outline-primary bg-white fw-semibold">
            <i class="bi bi-speedometer2 me-1"></i> Dashboard Kasir
        </a>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="sl-card p-3 mb-4">
        <form method="GET" action="{{ route('kasir.transactions.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Nota / Pelanggan</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Contoh: INV-2026 atau Budi..."
                >
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label small fw-semibold text-muted mb-1">Status Cucian</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="payment_status" class="form-label small fw-semibold text-muted mb-1">Status Pembayaran</label>
                <select name="payment_status" id="payment_status" class="form-select">
                    <option value="">Semua Pembayaran</option>
                    @foreach ($paymentStatuses as $paymentStatus)
                        <option value="{{ $paymentStatus }}" {{ request('payment_status') === $paymentStatus ? 'selected' : '' }}>
                            {{ $paymentStatus }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
                @if (request()->hasAny(['search', 'status', 'payment_status']))
                    <a href="{{ route('kasir.transactions.index') }}" class="btn btn-light border" title="Reset Filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="sl-card p-4">
        @if ($transactions->isEmpty())
            <div class="text-center py-5 px-3 rounded-3 bg-light border text-muted">
                <span class="sl-stat-icon bg-primary-subtle text-primary mx-auto mb-3">
                    <i class="bi bi-inbox"></i>
                </span>
                <h6 class="fw-bold text-dark mb-1">
                    {{ request()->hasAny(['search', 'status', 'payment_status']) ? 'Tidak ada transaksi yang sesuai dengan filter' : 'Belum ada pesanan laundry saat ini' }}
                </h6>
                <p class="small mb-0">
                    {{ request()->hasAny(['search', 'status', 'payment_status']) ? 'Coba ubah kata kunci pencarian atau reset filter.' : 'Pesanan yang dibuat pelanggan akan muncul di daftar ini.' }}
                </p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode Nota</th>
                            <th>Pelanggan</th>
                            <th>Paket</th>
                            <th>Antar-Jemput</th>
                            <th>Berat / Qty</th>
                            <th>Total Harga</th>
                            <th>Pembayaran</th>
                            <th>Status Cucian</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $trx)
                            <tr>
                                <td>
                                    <div class="fw-bold text-primary">{{ $trx->invoice_code }}</div>
                                    <small class="text-muted">{{ $trx->created_at->format('d M Y H:i') }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $trx->customer->name }}</div>
                                    <small class="text-muted">{{ $trx->customer->phone }}</small>
                                </td>
                                <td>
                                    <div>{{ $trx->package->name }}</div>
                                    <small class="text-muted">{{ $trx->package->formattedPrice() }}/{{ $trx->package->unit }}</small>
                                </td>
                                <td>
                                    @if ($trx->is_pickup)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1">
                                            <i class="bi bi-truck me-1"></i>Antar-Jemput
                                        </span>
                                        <div class="small text-muted" style="max-width: 180px;">{{ $trx->pickup_address }}</div>
                                    @else
                                        <span class="badge bg-light text-secondary border">Antar Sendiri</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($trx->weight_or_qty !== null)
                                        <span class="fw-semibold">{{ number_format((float) $trx->weight_or_qty, 2, ',', '.') }} {{ $trx->package->unit }}</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Belum Ditimbang</span>
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $trx->formattedTotalPrice() }}</td>
                                <td>
                                    <span class="badge {{ $trx->paymentBadgeClass() }}">{{ $trx->payment_status }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $trx->statusBadgeClass() }}">{{ $trx->status }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('kasir.transactions.edit', $trx) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil-square me-1"></i> Kelola
                                        </a>
                                        <form action="{{ route('kasir.transactions.destroy', $trx) }}" method="POST" onsubmit="return confirm('Hapus transaksi {{ $trx->invoice_code }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Transaksi">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
@endsection
