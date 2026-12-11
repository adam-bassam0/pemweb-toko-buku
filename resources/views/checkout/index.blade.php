@extends('layouts.app')

@section('title', 'Konfirmasi Checkout — BukuKu')

@section('content')
    <main class="container my-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-bag-check-fill me-2 text-primary"></i>Konfirmasi Pesanan</h2>
                <p class="text-muted mb-0">Periksa kembali daftar buku dan pilih metode pembayaran Anda.</p>
            </div>
            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Keranjang
            </a>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-md-8 col-lg-6">
                <div class="d-flex justify-content-between align-items-center position-relative">
                    <div class="text-center" style="z-index: 2;">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white fw-bold mb-1" style="width: 36px; height: 36px;">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div class="small fw-semibold text-dark">Keranjang</div>
                    </div>
                    <div class="text-center" style="z-index: 2;">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold mb-1" style="width: 36px; height: 36px; box-shadow: 0 0 0 4px var(--primary-light);">2</div>
                        <div class="small fw-bold text-primary">Checkout</div>
                    </div>
                    <div class="text-center" style="z-index: 2;">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light border text-muted fw-bold mb-1" style="width: 36px; height: 36px;">3</div>
                        <div class="small text-muted">Pembayaran</div>
                    </div>
                    <div class="position-absolute w-100 top-50 start-0 translate-middle-y" style="height: 2px; background: var(--oat-silk); z-index: 1;">
                        <div style="width: 50%; height: 100%; background: var(--primary);"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="table-card shadow-sm mb-4">
                    <div class="p-3 bg-slate-50 border-bottom border-slate-200 fw-bold text-slate-800">
                        <i class="bi bi-journal-check me-2 text-primary"></i>Daftar Buku Dipesan
                    </div>
                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th colspan="2">Buku</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart['items'] as $item)
                                    <tr>
                                        <td style="width: 70px;">
                                            <img src="{{ $item['cover'] ?: 'https://via.placeholder.com/60x80?text=No+Cover' }}" alt="Cover" class="cart-cover" onerror="this.src='https://via.placeholder.com/60x80?text=No+Cover'">
                                        </td>
                                        <td>
                                            <div class="fw-bold text-slate-900">{{ $item['judul'] }}</div>
                                            <div class="small text-muted"><i class="bi bi-person me-1"></i>{{ $item['penulis'] }}</div>
                                        </td>
                                        <td class="text-end text-nowrap">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                        <td class="text-center fw-semibold">{{ $item['jumlah'] }}</td>
                                        <td class="text-end fw-bold text-slate-900 text-nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cart-summary-card">
                    <h5 class="fw-bold text-slate-900 mb-3">Ringkasan Pesanan</h5>

                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>Nama Pemesan</span>
                        <span class="text-slate-900 fw-semibold">{{ auth()->user()->nama }}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>Email Pemesan</span>
                        <span class="text-slate-900 fw-semibold text-truncate ms-2">{{ auth()->user()->email }}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>Total Item</span>
                        <span class="text-slate-900 fw-semibold">{{ $cart['count'] }} buku</span>
                    </div>

                    <hr class="border-slate-200 my-3">

                    <div class="d-flex justify-content-between align-items-baseline mb-4">
                        <span class="fw-bold text-slate-900">Total Pembayaran</span>
                        <span class="h4 fw-bold text-primary mb-0">Rp {{ number_format($cart['total'], 0, ',', '.') }}</span>
                    </div>

                    <form action="{{ route('checkout.store') }}" method="POST" onsubmit="return confirm('Proses pesanan Anda sekarang? Stok buku akan langsung dikurangi.');">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold text-slate-900 mb-2">Pilih Metode Pembayaran</label>

                            <div class="form-check p-0 mb-2">
                                <input class="d-none payment-method-input" type="radio" name="metode" id="metode-qris" value="qris" @checked(old('metode', 'qris') === 'qris')>
                                <label class="payment-method-card" for="metode-qris">
                                    <div class="d-flex align-items-center justify-content-center bg-white rounded-3 p-2 border" style="width: 48px; height: 48px;">
                                        <i class="bi bi-qr-code text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-slate-900">QRIS Instan</div>
                                        <div class="small text-muted">Scan via GoPay, OVO, Dana, BCA, dll.</div>
                                    </div>
                                </label>
                            </div>

                            <div class="form-check p-0 mb-3">
                                <input class="d-none payment-method-input" type="radio" name="metode" id="metode-transfer" value="transfer" @checked(old('metode') === 'transfer')>
                                <label class="payment-method-card" for="metode-transfer">
                                    <div class="d-flex align-items-center justify-content-center bg-white rounded-3 p-2 border" style="width: 48px; height: 48px;">
                                        <i class="bi bi-bank text-success fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-slate-900">Transfer Bank</div>
                                        <div class="small text-muted">Rekening BCA / Mandiri BukuKu</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        @error('metode')
                            <div class="alert alert-danger py-2 small">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold d-flex align-items-center justify-content-center gap-2 mb-3">
                            <i class="bi bi-shield-check"></i>Buat Pesanan Sekarang
                        </button>
                    </form>

                    <div class="small text-muted p-3 bg-slate-50 rounded-3 border border-slate-200">
                        <i class="bi bi-database-check text-success me-1"></i>
                        Transaksi diproteksi oleh ACID database transactions untuk menjamin integritas stok dan pemesanan.
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
