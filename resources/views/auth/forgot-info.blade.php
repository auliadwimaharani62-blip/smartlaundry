@extends('layouts.app')

@section('title', 'Reset Kata Sandi')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-6 col-lg-5">
            <div class="sl-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="sl-stat-icon bg-primary text-white mx-auto mb-3">
                        <i class="bi bi-key-fill"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Reset Kata Sandi</h4>
                    <p class="text-muted small mb-0">Masukkan Email dan Nomor HP yang terdaftar untuk membuat kata sandi baru.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 small">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.directReset') }}" novalidate data-loading-form>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email Terdaftar</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Nomor HP / WhatsApp Terdaftar</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="form-control @error('phone') is-invalid @enderror"
                            required
                        >
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Kata Sandi Baru</label>
                        <div class="input-group">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 6 karakter"
                                required
                            >
                            <button
                                class="btn btn-outline-secondary"
                                type="button"
                                onclick="togglePassword('password', this)"
                                aria-label="Tampilkan atau sembunyikan kata sandi baru"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <div class="input-group">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi kata sandi baru"
                                required
                            >
                            <button
                                class="btn btn-outline-secondary"
                                type="button"
                                onclick="togglePassword('password_confirmation', this)"
                                aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi baru"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-2" data-loading-text="Menyimpan...">
                        <i class="bi bi-check-circle me-1"></i> Simpan Kata Sandi Baru
                    </button>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Masuk
                    </a>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
@endsection
