@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="sl-hero p-4 p-md-5 mb-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 mb-3">
                    <i class="bi bi-stars me-1"></i> Layanan Laundry Modern &amp; Antar-Jemput
                </span>
                <h1 class="display-6 fw-bold text-dark mb-3">
                    Cucian Bersih, Wangi, dan Rapi Tanpa Harus Keluar Rumah
                </h1>
                <p class="lead text-secondary mb-4">
                    Pesan layanan laundry secara online bersama <strong>SmartLaundry</strong>. Pilih paket sesuai kebutuhan, aktifkan fitur antar-jemput, dan pantau status cucian Anda secara real-time.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 fw-semibold">
                        <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4 fw-semibold bg-white">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Akun
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="sl-card p-4">
                    <h5 class="fw-bold text-primary mb-3">
                        <i class="bi bi-check2-circle me-2"></i>Keunggulan SmartLaundry
                    </h5>
                    <ul class="list-unstyled mb-0 d-grid gap-3">
                        <li class="d-flex align-items-start gap-3">
                            <span class="sl-stat-icon bg-primary-subtle text-primary flex-shrink-0">
                                <i class="bi bi-truck"></i>
                            </span>
                            <div>
                                <div class="fw-semibold">Gratis Pengajuan Antar-Jemput</div>
                                <small class="text-muted">Cukup centang opsi antar-jemput saat memesan, kurir kami siap menjemput ke alamat Anda.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <span class="sl-stat-icon bg-info-subtle text-info flex-shrink-0">
                                <i class="bi bi-clock-history"></i>
                            </span>
                            <div>
                                <div class="fw-semibold">Pantau Status Real-Time</div>
                                <small class="text-muted">Ketahui tahap cucian mulai dari penjemputan, proses cuci, hingga siap diambil atau diantar.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <span class="sl-stat-icon bg-success-subtle text-success flex-shrink-0">
                                <i class="bi bi-receipt-cutoff"></i>
                            </span>
                            <div>
                                <div class="fw-semibold">Nota &amp; Harga Transparan</div>
                                <small class="text-muted">Harga dihitung otomatis sesuai berat atau jumlah aktual setelah ditimbang oleh kasir.</small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-1">Daftar Paket Layanan</h3>
            <p class="text-muted mb-0">Pilih paket laundry terbaik dengan harga terjangkau dan hasil maksimal.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($packages as $package)
            <div class="col-sm-6 col-lg-3">
                <div class="sl-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="sl-stat-icon bg-primary-subtle text-primary">
                                <i class="bi bi-basket2-fill"></i>
                            </span>
                            <span class="badge bg-light text-primary border">
                                Est. {{ $package->estimated_days }} hari
                            </span>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $package->name }}</h5>
                    </div>
                    <div class="pt-3 border-top mt-3">
                        <div class="fs-4 fw-bold text-primary">
                            {{ $package->formattedPrice() }}
                            <span class="fs-6 fw-normal text-muted">/ {{ $package->unit }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">Belum ada data paket laundry tersedia.</div>
            </div>
        @endforelse
    </div>
@endsection
