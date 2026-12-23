@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="row justify-content-center py-5">
        <div class="col-md-6 text-center">
            <div class="sl-card p-5">
                <div class="sl-stat-icon bg-danger-subtle text-danger mx-auto mb-3" style="width: 64px; height: 64px; font-size: 2rem;">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h2 class="fw-bold mb-2">403 — Akses Ditolak</h2>
                <p class="text-muted mb-4">
                    Maaf, Anda tidak memiliki hak akses untuk membuka halaman ini.
                </p>
                <a href="{{ route('home') }}" class="btn btn-primary px-4 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection
