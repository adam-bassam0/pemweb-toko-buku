@extends('layouts.guest')

@section('title', 'Daftar Akun — BukuKu')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5 col-xl-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="brand-icon-box mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.3rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <h4 class="fw-bold text-slate-900 mb-1">Buat Akun Baru</h4>
                        <p class="text-muted small">Daftar sekarang untuk kemudahan belanja dan melacak pesanan Anda.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3 small" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('register.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama" id="nama" class="form-control border-start-0 ps-0" placeholder="Nama lengkap Anda" value="{{ old('nama') }}" required maxlength="100" autofocus autocomplete="name">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="nama@email.com" value="{{ old('email') }}" required maxlength="150" autocomplete="email">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="password" class="form-control border-start-0 ps-0" placeholder="Minimal 8 karakter" required minlength="8" autocomplete="new-password">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-shield-check"></i></span>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-start-0 ps-0" placeholder="Ketik ulang password" required minlength="8" autocomplete="new-password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold mb-3 shadow-sm">
                            <i class="bi bi-person-check me-1"></i>Daftar Sekarang
                        </button>
                    </form>

                    <div class="text-center small text-muted">
                        Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-primary">Masuk di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
