@extends('layouts.app')

@section('title', 'Kelola Transaksi ' . $transaction->invoice_code)

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="fw-bold mb-0">Kelola Transaksi {{ $transaction->invoice_code }}</h3>
                    <small class="text-muted">Dibuat pada {{ $transaction->created_at->format('d M Y, H:i') }} WIB</small>
                </div>
                <a href="{{ route('kasir.transactions.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>

            <div class="row g-4">
                {{-- Ringkasan Info Pelanggan & Pesanan --}}
                <div class="col-md-5">
                    <div class="sl-card p-4 h-100">
                        <h6 class="fw-bold text-primary text-uppercase small mb-3">Informasi Pesanan</h6>

                        <dl class="row mb-0 small g-2">
                            <dt class="col-5 text-muted">Kode Nota</dt>
                            <dd class="col-7 fw-bold text-primary">{{ $transaction->invoice_code }}</dd>

                            <dt class="col-5 text-muted">Pelanggan</dt>
                            <dd class="col-7 fw-semibold">{{ $transaction->customer->name }}</dd>

                            <dt class="col-5 text-muted">Nomor HP</dt>
                            <dd class="col-7">{{ $transaction->customer->phone }}</dd>

                            <dt class="col-5 text-muted">Paket Dipilih</dt>
                            <dd class="col-7 fw-semibold">{{ $transaction->package->name }}</dd>

                            <dt class="col-5 text-muted">Tarif Paket</dt>
                            <dd class="col-7">{{ $transaction->package->formattedPrice() }} / {{ $transaction->package->unit }}</dd>

                            <dt class="col-5 text-muted">Layanan</dt>
                            <dd class="col-7">
                                @if ($transaction->is_pickup)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Antar-Jemput</span>
                                @else
                                    <span class="badge bg-light text-secondary border">Antar Sendiri</span>
                                @endif
                            </dd>

                            @if ($transaction->is_pickup)
                                <dt class="col-5 text-muted">Alamat Jemput</dt>
                                <dd class="col-7">{{ $transaction->pickup_address }}</dd>
                            @endif
                        </dl>
                    </div>
                </div>

                {{-- Form Update Berat, Status & Pembayaran --}}
                <div class="col-md-7">
                    <div class="sl-card p-4">
                        <h6 class="fw-bold text-primary text-uppercase small mb-3">Update Penimbangan &amp; Status</h6>

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-3 small mb-3" role="alert">
                                <div class="fw-semibold mb-1">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> Perubahan belum dapat disimpan. Periksa isian berikut:
                                </div>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('kasir.transactions.update', $transaction) }}" novalidate data-loading-form>
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="weight_or_qty" class="form-label fw-semibold">
                                    Berat / Jumlah Aktual ({{ $transaction->package->unit }})
                                </label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0.1"
                                        id="weight_or_qty"
                                        name="weight_or_qty"
                                        value="{{ old('weight_or_qty', $transaction->weight_or_qty) }}"
                                        class="form-control @error('weight_or_qty') is-invalid @enderror"
                                        placeholder="Contoh: 3.5"
                                    >
                                    <span class="input-group-text text-uppercase fw-semibold">{{ $transaction->package->unit }}</span>
                                    @error('weight_or_qty')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">Kosongkan jika cucian belum ditimbang/dihitung.</div>
                            </div>

                            <div class="p-3 rounded-3 bg-primary-subtle border border-primary-subtle mb-3 d-flex justify-content-between align-items-center">
                                <span class="fw-semibold text-primary">Total Biaya Otomatis:</span>
                                <span class="fs-5 fw-bold text-primary" id="totalPricePreview">
                                    {{ $transaction->formattedTotalPrice() }}
                                </span>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="status" class="form-label fw-semibold">Status Cucian</label>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status }}" {{ old('status', $transaction->status) === $status ? 'selected' : '' }}>
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="payment_status" class="form-label fw-semibold">Status Pembayaran</label>
                                    <select name="payment_status" id="payment_status" class="form-select @error('payment_status') is-invalid @enderror" required>
                                        @foreach ($paymentStatuses as $paymentStatus)
                                            <option value="{{ $paymentStatus }}" {{ old('payment_status', $transaction->payment_status) === $paymentStatus ? 'selected' : '' }}>
                                                {{ $paymentStatus }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('payment_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="notes" class="form-label fw-semibold">Catatan Tambahan</label>
                                <textarea
                                    name="notes"
                                    id="notes"
                                    rows="2"
                                    class="form-control @error('notes') is-invalid @enderror"
                                >{{ old('notes', $transaction->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('kasir.transactions.index') }}" class="btn btn-light border">Batal</a>
                                <button type="submit" class="btn btn-primary fw-semibold px-4" data-loading-text="Memproses...">
                                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const weightInput = document.getElementById('weight_or_qty');
        const previewEl = document.getElementById('totalPricePreview');
        const unitPrice = {{ $transaction->package->price }};

        function updateTotalPreview() {
            const val = parseFloat(weightInput.value);
            const total = !isNaN(val) && val > 0 ? Math.round(val * unitPrice) : 0;
            previewEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        weightInput.addEventListener('input', updateTotalPreview);
        updateTotalPreview();
    });
</script>
@endpush
