@extends('layouts.app')

@section('title', 'Keranjang Belanja — BukuKu')

@section('content')
    <main class="container my-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-cart3 me-2 text-primary"></i>Keranjang Belanja</h2>
                <p class="text-muted mb-0">Kelola daftar buku yang ingin Anda beli sebelum melakukan checkout.</p>
            </div>
            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Lanjut Belanja
            </a>
        </div>

        @if (session('cart_message'))
            @php($pesan = session('cart_message'))
            <div class="alert alert-{{ $pesan['type'] }} alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i>{{ $pesan['text'] }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($cart['items'] === [])
            <div class="card border-0 shadow-sm rounded-4 text-center py-5 bg-white">
                <div class="card-body">
                    <div class="d-inline-flex p-4 rounded-circle bg-light text-muted mb-3">
                        <i class="bi bi-cart-x display-3 text-secondary"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Keranjang Belanja Masih Kosong</h4>
                    <p class="text-muted mb-4 mx-auto" style="max-width: 450px;">
                        Anda belum menambahkan buku apa pun ke keranjang. Jelajahi ribuan koleksi buku menarik kami!
                    </p>
                    <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-compass me-1"></i>Mulai Jelajahi Buku
                    </a>
                </div>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="table-card shadow-sm mb-3">
                        <div class="table-responsive">
                            <table class="table table-modern align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th colspan="2">Buku</th>
                                        <th>Harga</th>
                                        <th style="min-width: 140px;">Jumlah</th>
                                        <th>Subtotal</th>
                                        <th width="50" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart['items'] as $item)
                                        <tr>
                                            <td style="width: 70px;">
                                                <a href="{{ route('books.show', $item['id']) }}">
                                                    <img class="cart-cover" src="{{ $item['cover'] ?: 'https://via.placeholder.com/70x90?text=No+Cover' }}" alt="Cover buku" onerror="this.src='https://via.placeholder.com/70x90?text=No+Cover'">
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ route('books.show', $item['id']) }}" class="text-dark fw-bold text-decoration-none d-block mb-1">{{ $item['judul'] }}</a>
                                                <div class="small text-muted mb-1"><i class="bi bi-person me-1"></i>{{ $item['penulis'] }}</div>
                                                <span class="badge bg-secondary-subtle text-secondary small">Stok: {{ $item['stok'] }}</span>
                                            </td>
                                            <td class="text-nowrap">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                            <td>
                                                <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="d-flex align-items-center gap-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="jumlah" class="form-control form-control-sm text-center" min="1" max="{{ $item['stok'] }}" value="{{ $item['jumlah'] }}" style="max-width: 65px;">
                                                    <button class="btn btn-outline-primary btn-sm" type="submit" title="Perbarui jumlah">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="fw-bold text-slate-900 text-nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger btn-sm p-1 px-2" type="submit" title="Hapus dari keranjang">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan seluruh buku di keranjang?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" type="submit">
                                <i class="bi bi-trash3 me-1"></i>Kosongkan Keranjang
                            </button>
                        </form>
                        <span class="small text-muted">Total: <strong>{{ $cart['count'] }}</strong> buku</span>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cart-summary-card">
                        <h5 class="fw-bold text-slate-900 mb-3">Ringkasan Belanja</h5>

                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span>Total Item</span>
                            <span class="text-dark fw-semibold">{{ $cart['count'] }} buku</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span>Estimasi Ongkir</span>
                            <span class="badge bg-success-subtle text-success">Gratis</span>
                        </div>

                        <hr class="border-slate-200 my-3">

                        <div class="d-flex justify-content-between align-items-baseline mb-4">
                            <span class="fw-bold text-slate-900">Total Tagihan</span>
                            <span class="h4 fw-bold text-primary mb-0">Rp {{ number_format($cart['total'], 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg w-100 fw-bold d-flex align-items-center justify-content-center gap-2 mb-3">
                            <i class="bi bi-lock-fill"></i>Lanjut ke Checkout
                        </a>

                        <div class="p-3 bg-slate-50 rounded-3 border border-slate-200 small text-muted">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-shield-check text-success fs-5"></i>
                                <span>Transaksi Aman &amp; Terenkripsi</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-qr-code-scan text-primary fs-5"></i>
                                <span>Mendukung QRIS &amp; Transfer Bank</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </main>
@endsection
