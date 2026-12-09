@extends('layouts.guest')

@section('title', 'Masuk — BukuKu')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5 col-xl-4">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="brand-icon-box mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.3rem;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h4 class="fw-bold text-slate-900 mb-1">Selamat Datang Kembali</h4>
                        <p class="text-muted small">Masuk untuk melanjutkan pesanan Anda di BukuKu</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3 small" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus autocomplete="email">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 ps-0" placeholder="••••••••" required autocomplete="current-password">
                                <button class="btn btn-outline-secondary border-start-0 bg-white" type="button" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold mb-3 shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </button>
                    </form>

                    <div class="text-center small text-muted mb-4">
                        Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold text-primary">Daftar sekarang</a>
                    </div>

                    <div class="p-3 bg-slate-50 rounded-3 border border-slate-200">
                        <div class="small fw-bold text-slate-700 mb-2 d-flex align-items-center">
                            <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Klik Cepat Akun Demo:
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary flex-grow-1" onclick="fillDemo('admin@bukuku.test', 'admin123')">
                                <i class="bi bi-shield-lock me-1"></i>Admin
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary flex-grow-1" onclick="fillDemo('budi@bukuku.test', 'user123')">
                                <i class="bi bi-person me-1"></i>Pelanggan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function fillDemo(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
        }

        const toggleBtn = document.getElementById('togglePassword');
        const passInput = document.getElementById('password');
        toggleBtn.addEventListener('click', function () {
            const isPassword = passInput.type === 'password';
            passInput.type = isPassword ? 'text' : 'password';
            this.querySelector('i').className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
@endpush
