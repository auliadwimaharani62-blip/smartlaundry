@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Dashboard Operasional Kasir</h3>
            <p class="text-muted mb-0">Ringkasan antrean cucian, pendapatan, dan pengelolaan paket layanan SmartLaundry.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('kasir.transactions.index') }}" class="btn btn-primary fw-semibold">
                <i class="bi bi-receipt me-1"></i> Kelola Semua Pesanan
            </a>
            <a href="{{ route('kasir.packages.index') }}" class="btn btn-outline-primary bg-white fw-semibold">
                <i class="bi bi-box-seam me-1"></i> Kelola Paket Laundry
            </a>
        </div>
    </div>

    {{-- Statistik Status & Pendapatan --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="sl-card p-3 h-100 d-flex align-items-center gap-3">
                <span class="sl-stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </span>
                <div>
                    <div class="text-muted small">Menunggu Penjemputan</div>
                    <div class="fs-4 fw-bold">{{ $stats['menunggu'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="sl-card p-3 h-100 d-flex align-items-center gap-3">
                <span class="sl-stat-icon bg-info-subtle text-info">
                    <i class="bi bi-droplet-half"></i>
                </span>
                <div>
                    <div class="text-muted small">Proses Cuci</div>
                    <div class="fs-4 fw-bold">{{ $stats['proses'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="sl-card p-3 h-100 d-flex align-items-center gap-3">
                <span class="sl-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-truck"></i>
                </span>
                <div>
                    <div class="text-muted small">Siap Diantar/Diambil</div>
                    <div class="fs-4 fw-bold">{{ $stats['siap'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="sl-card p-3 h-100 d-flex align-items-center gap-3">
                <span class="sl-stat-icon bg-success-subtle text-success">
                    <i class="bi bi-cash-stack"></i>
                </span>
                <div>
                    <div class="text-muted small">Pendapatan Lunas</div>
                    <div class="fs-5 fw-bold">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Pesanan Terbaru --}}
    <div class="sl-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-list-check text-primary me-2"></i>Pesanan Masuk Terbaru
            </h5>
            <a href="{{ route('kasir.transactions.index') }}" class="btn btn-sm btn-outline-primary">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if ($recentTransactions->isEmpty())
            <div class="text-center py-5 px-3 rounded-3 bg-light border text-muted">
                <span class="sl-stat-icon bg-primary-subtle text-primary mx-auto mb-3">
                    <i class="bi bi-inbox"></i>
                </span>
                <h6 class="fw-bold text-dark mb-1">Belum ada pesanan laundry saat ini</h6>
                <p class="small mb-0">Pesanan baru dari pelanggan akan otomatis tampil di sini.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode Nota</th>
                            <th>Pelanggan</th>
                            <th>Paket</th>
                            <th>Layanan</th>
                            <th>Berat/Qty</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentTransactions as $trx)
                            <tr>
                                <td class="fw-bold text-primary">{{ $trx->invoice_code }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $trx->customer->name }}</div>
                                    <small class="text-muted">{{ $trx->customer->phone }}</small>
                                </td>
                                <td>{{ $trx->package->name }}</td>
                                <td>
                                    @if ($trx->is_pickup)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Antar-Jemput</span>
                                    @else
                                        <span class="badge bg-light text-secondary border">Antar Sendiri</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($trx->weight_or_qty !== null)
                                        {{ number_format((float) $trx->weight_or_qty, 2, ',', '.') }} {{ $trx->package->unit }}
                                    @else
                                        <span class="text-muted small fst-italic">Belum ditimbang</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $trx->formattedTotalPrice() }}</td>
                                <td>
                                    <span class="badge {{ $trx->paymentBadgeClass() }}">{{ $trx->payment_status }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $trx->statusBadgeClass() }}">{{ $trx->status }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('kasir.transactions.edit', $trx) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil-square me-1"></i> Kelola
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
