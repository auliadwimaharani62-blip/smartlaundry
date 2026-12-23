@extends('layouts.app')

@section('title', 'Kelola Paket Laundry')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Kelola Paket Laundry</h3>
            <p class="text-muted mb-0">Tambah, ubah, dan atur tarif paket layanan laundry yang tersedia untuk pelanggan.</p>
        </div>
        <a href="{{ route('kasir.packages.create') }}" class="btn btn-primary fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Paket Baru
        </a>
    </div>

    <div class="sl-card p-4">
        @if ($packages->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-box-seam fs-1 d-block mb-2 text-primary opacity-50"></i>
                <p class="mb-2">Belum ada paket laundry terdaftar.</p>
                <a href="{{ route('kasir.packages.create') }}" class="btn btn-primary btn-sm">Tambah Paket Pertama</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Paket</th>
                            <th>Satuan</th>
                            <th>Harga Satuan</th>
                            <th>Estimasi Selesai</th>
                            <th>Jumlah Transaksi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($packages as $index => $package)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $package->name }}</td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle text-uppercase">
                                        {{ $package->unit }}
                                    </span>
                                </td>
                                <td class="fw-semibold text-primary">
                                    {{ $package->formattedPrice() }} / {{ $package->unit }}
                                </td>
                                <td>{{ $package->estimated_days }} hari</td>
                                <td>{{ $package->transactions_count }} pesanan</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('kasir.packages.edit', $package) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </a>
                                        <form action="{{ route('kasir.packages.destroy', $package) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus paket {{ addslashes($package->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
