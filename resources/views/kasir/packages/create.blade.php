@extends('layouts.app')

@section('title', 'Tambah Paket Laundry')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold mb-0">Tambah Paket Laundry</h3>
                <a href="{{ route('kasir.packages.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="sl-card p-4">
                @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 small mb-3" role="alert">
                        <div class="fw-semibold mb-1">
                            <i class="bi bi-exclamation-circle-fill me-1"></i> Paket belum dapat disimpan. Periksa isian berikut:
                        </div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('kasir.packages.store') }}" novalidate data-loading-form>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Paket</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Cuci Express 6 Jam"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="unit" class="form-label fw-semibold">Satuan</label>
                            <select name="unit" id="unit" class="form-select @error('unit') is-invalid @enderror" required>
                                <option value="kg" {{ old('unit', 'kg') === 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                <option value="pcs" {{ old('unit') === 'pcs' ? 'selected' : '' }}>Satuan / Potong (pcs)</option>
                            </select>
                            @error('unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="estimated_days" class="form-label fw-semibold">Estimasi Pengerjaan (Hari)</label>
                            <input
                                type="number"
                                id="estimated_days"
                                name="estimated_days"
                                value="{{ old('estimated_days', 2) }}"
                                min="1"
                                max="30"
                                class="form-control @error('estimated_days') is-invalid @enderror"
                                required
                            >
                            @error('estimated_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="price" class="form-label fw-semibold">Harga per Satuan (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                id="price"
                                name="price"
                                value="{{ old('price') }}"
                                min="500"
                                step="100"
                                class="form-control @error('price') is-invalid @enderror"
                                placeholder="Contoh: 7000"
                                required
                            >
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('kasir.packages.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary fw-semibold px-4" data-loading-text="Memproses...">
                            <i class="bi bi-save me-1"></i> Simpan Paket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
