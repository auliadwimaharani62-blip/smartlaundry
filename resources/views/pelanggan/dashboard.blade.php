@extends('layouts.app')

@section('title', 'Portal Pelanggan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Halo, {{ $user->name }}!</h3>
            <p class="text-muted mb-0">Buat pesanan laundry baru dan pantau status cucian Anda secara real-time.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
            <i class="bi bi-telephone me-1"></i> {{ $user->phone }}
        </span>
    </div>

    {{-- Ringkasan Statistik Pelanggan --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="sl-card p-3 h-100 d-flex align-items-center gap-3">
                <span class="sl-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-bag-check"></i>
                </span>
                <div>
                    <div class="text-muted small">Total Pesanan</div>
                    <div class="fs-4 fw-bold">{{ $stats['total_orders'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="sl-card p-3 h-100 d-flex align-items-center gap-3">
                <span class="sl-stat-icon bg-info-subtle text-info">
                    <i class="bi bi-arrow-repeat"></i>
                </span>
                <div>
                    <div class="text-muted small">Sedang Diproses</div>
                    <div class="fs-4 fw-bold">{{ $stats['active_orders'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="sl-card p-3 h-100 d-flex align-items-center gap-3">
                <span class="sl-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-box-seam"></i>
                </span>
                <div>
                    <div class="text-muted small">Siap Diantar/Diambil</div>
                    <div class="fs-4 fw-bold">{{ $stats['ready_orders'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="sl-card p-3 h-100 d-flex align-items-center gap-3">
                <span class="sl-stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-wallet2"></i>
                </span>
                <div>
                    <div class="text-muted small">Tagihan Belum Bayar</div>
                    <div class="fs-5 fw-bold">Rp {{ number_format($stats['unpaid_total'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Form Buat Pesanan Baru (Create) --}}
        <div class="col-lg-4">
            <div class="sl-card p-4">
                <h5 class="fw-bold text-primary mb-3">
                    <i class="bi bi-plus-circle me-2"></i>Buat Pesanan Baru
                </h5>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 small mb-3" role="alert">
                        <div class="fw-semibold mb-1">
                            <i class="bi bi-exclamation-circle-fill me-1"></i> Pesanan belum dapat dikirim. Periksa isian berikut:
                        </div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('pelanggan.orders.store') }}" novalidate data-loading-form>
                    @csrf

                    <div class="mb-3">
                        <label for="package_id" class="form-label fw-semibold">Pilih Paket Laundry</label>
                        <select
                            name="package_id"
                            id="package_id"
                            class="form-select @error('package_id') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Paket --</option>
                            @foreach ($packages as $package)
                                <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                    {{ $package->name }} — {{ $package->formattedPrice() }}/{{ $package->unit }} ({{ $package->estimated_days }} hari)
                                </option>
                            @endforeach
                        </select>
                        @error('package_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Total harga akan dihitung kasir setelah cucian ditimbang/dihitung.</div>
                    </div>

                    <div class="mb-3 p-3 rounded-3 bg-light border">
                        <div class="form-check form-switch mb-0">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                role="switch"
                                id="is_pickup"
                                name="is_pickup"
                                value="1"
                                {{ old('is_pickup') ? 'checked' : '' }}
                            >
                            <label class="form-check-label fw-semibold" for="is_pickup">
                                <i class="bi bi-truck text-primary me-1"></i> Layanan Antar-Jemput
                            </label>
                        </div>
                        <small class="text-muted d-block mt-1">
                            Aktifkan jika ingin kurir kami menjemput &amp; mengantar cucian ke alamat Anda.
                        </small>
                    </div>

                    <div class="mb-3 {{ old('is_pickup') ? '' : 'd-none' }}" id="pickupAddressWrapper">
                        <label for="pickup_address" class="form-label fw-semibold">Alamat Penjemputan</label>
                        <textarea
                            name="pickup_address"
                            id="pickup_address"
                            rows="3"
                            class="form-control @error('pickup_address') is-invalid @enderror"
                            placeholder="Masukkan alamat lengkap penjemputan..."
                        >{{ old('pickup_address', $user->address) }}</textarea>
                        @error('pickup_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Otomatis diisi dari alamat profil Anda dan dapat diubah bila perlu.</div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-semibold">Catatan Tambahan <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea
                            name="notes"
                            id="notes"
                            rows="2"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Contoh: Pisahkan baju putih, jangan pakai pewangi menyengat..."
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" data-loading-text="Memproses...">
                        <i class="bi bi-send me-1"></i> Kirim Pesanan
                    </button>
                </form>
            </div>
        </div>

        {{-- Riwayat Pesanan Pelanggan (Read Only) --}}
        <div class="col-lg-8">
            <div class="sl-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pesanan Saya
                    </h5>
                    <span class="badge bg-light text-secondary border">{{ $transactions->count() }} Pesanan</span>
                </div>

                @if ($transactions->isEmpty())
                    <div class="text-center py-5 px-3 rounded-3 bg-light border text-muted">
                        <span class="sl-stat-icon bg-primary-subtle text-primary mx-auto mb-3">
                            <i class="bi bi-inbox"></i>
                        </span>
                        <h6 class="fw-bold text-dark mb-1">Belum ada pesanan laundry saat ini</h6>
                        <p class="small mb-0">Gunakan formulir di samping untuk membuat pesanan pertama Anda.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Kode Nota</th>
                                    <th>Paket &amp; Berat</th>
                                    <th>Antar-Jemput</th>
                                    <th>Total Harga</th>
                                    <th>Pembayaran</th>
                                    <th>Status Cucian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $trx)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-primary">{{ $trx->invoice_code }}</div>
                                            <small class="text-muted">{{ $trx->created_at->format('d M Y, H:i') }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $trx->package->name }}</div>
                                            <small class="text-muted">
                                                @if ($trx->weight_or_qty !== null)
                                                    {{ number_format((float) $trx->weight_or_qty, 2, ',', '.') }} {{ $trx->package->unit }}
                                                    ({{ $trx->package->formattedPrice() }}/{{ $trx->package->unit }})
                                                @else
                                                    <span class="fst-italic">Menunggu ditimbang kasir</span>
                                                @endif
                                            </small>
                                            @if ($trx->notes)
                                                <div class="small text-secondary mt-1">
                                                    <i class="bi bi-chat-left-text me-1"></i>{{ $trx->notes }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($trx->is_pickup)
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1">
                                                    <i class="bi bi-truck me-1"></i>Antar-Jemput
                                                </span>
                                                <div class="small text-muted" style="max-width: 190px;">
                                                    {{ $trx->pickup_address }}
                                                </div>
                                            @else
                                                <span class="badge bg-light text-secondary border">
                                                    <i class="bi bi-shop me-1"></i>Antar Sendiri
                                                </span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">
                                            @if ($trx->weight_or_qty !== null)
                                                {{ $trx->formattedTotalPrice() }}
                                            @else
                                                <span class="text-muted fw-normal small">Belum dihitung</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $trx->paymentBadgeClass() }}">
                                                {{ $trx->payment_status }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $trx->statusBadgeClass() }} px-2 py-1">
                                                {{ $trx->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pickupCheckbox = document.getElementById('is_pickup');
        const addressWrapper = document.getElementById('pickupAddressWrapper');
        const addressInput = document.getElementById('pickup_address');
        const defaultAddress = @json($user->address);

        function syncPickupAddress() {
            if (pickupCheckbox.checked) {
                addressWrapper.classList.remove('d-none');
                addressInput.setAttribute('required', 'required');
                if (!addressInput.value.trim()) {
                    addressInput.value = defaultAddress;
                }
            } else {
                addressWrapper.classList.add('d-none');
                addressInput.removeAttribute('required');
            }
        }

        pickupCheckbox.addEventListener('change', syncPickupAddress);
        syncPickupAddress();
    });
</script>
@endpush
