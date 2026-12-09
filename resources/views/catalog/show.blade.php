@extends('layouts.app')

@section('title', $buku->judul.' — BukuKu')

@section('content')
    <main class="container my-5 flex-grow-1">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-white px-3 py-2 rounded-3 border border-slate-200 shadow-xs">
                <li class="breadcrumb-item">
                    <a href="{{ route('catalog') }}" class="text-decoration-none"><i class="bi bi-house me-1"></i>Beranda</a>
                </li>
                @if ($buku->kategori)
                    <li class="breadcrumb-item">
                        <a href="{{ route('catalog', ['kategori' => $buku->kategori->slug]) }}" class="text-decoration-none">{{ $buku->kategori->nama }}</a>
                    </li>
                @endif
                <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width: 320px;">{{ $buku->judul }}</li>
            </ol>
        </nav>

        <div class="card detail-card border-0 shadow-sm overflow-hidden bg-white mb-5">
            <div class="row g-0">
                <div class="col-lg-5 p-4 p-md-5 d-flex flex-column align-items-center justify-content-center bg-slate-50 border-end border-slate-200">
                    <div class="detail-cover-wrapper w-100" style="max-width: 340px;">
                        <img
                            src="{{ $buku->cover ?: 'https://via.placeholder.com/340x480?text=No+Cover' }}"
                            alt="Cover {{ $buku->judul }}"
                            class="img-fluid w-100"
                            onerror="this.src='https://via.placeholder.com/340x480?text=No+Cover'"
                        >
                    </div>

                    <div class="w-100 mt-4 pt-3 border-top border-slate-200" style="max-width: 340px;">
                        <div class="d-flex align-items-center gap-2 small text-muted mb-2">
                            <i class="bi bi-shield-check text-success fs-5"></i>
                            <span>100% Produk Original langsung dari penerbit</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 small text-muted mb-2">
                            <i class="bi bi-box-seam text-primary fs-5"></i>
                            <span>Kemasan rapi dan aman dengan bubble wrap</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 small text-muted">
                            <i class="bi bi-arrow-clockwise text-warning fs-5"></i>
                            <span>Garansi tukar jika ada cacat cetak</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 p-4 p-md-5 d-flex flex-column">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        @if ($buku->kategori)
                            <a href="{{ route('catalog', ['kategori' => $buku->kategori->slug]) }}" class="badge category-badge text-decoration-none">
                                <i class="bi bi-tag-fill me-1"></i>{{ $buku->kategori->nama }}
                            </a>
                        @endif

                        @if ($buku->stok > 10)
                            <span class="badge bg-success-subtle text-success">
                                <i class="bi bi-check-circle me-1"></i>Stok Tersedia ({{ $buku->stok }} unit)
                            </span>
                        @elseif ($buku->stok > 0)
                            <span class="badge bg-warning-subtle text-warning">
                                <i class="bi bi-exclamation-triangle me-1"></i>Stok Terbatas ({{ $buku->stok }} unit)
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger">
                                <i class="bi bi-x-circle me-1"></i>Stok Habis
                            </span>
                        @endif
                    </div>

                    <h1 class="h2 fw-bold text-slate-900 mb-3" style="letter-spacing: -0.02em;">{{ $buku->judul }}</h1>

                    <div class="p-3 bg-slate-50 rounded-3 border border-slate-200 mb-4">
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <div class="small text-muted">Penulis</div>
                                <div class="fw-semibold text-slate-800"><i class="bi bi-person me-1 text-primary"></i>{{ $buku->penulis }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Penerbit</div>
                                <div class="fw-semibold text-slate-800"><i class="bi bi-building me-1 text-primary"></i>{{ $buku->penerbit }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="detail-price-box d-flex align-items-baseline justify-content-between mb-4">
                        <div>
                            <div class="small text-muted text-uppercase fw-semibold" style="letter-spacing: 0.05em;">Harga Satuan</div>
                            <h2 class="h1 fw-bold text-primary mb-0">Rp {{ number_format((float) $buku->harga, 0, ',', '.') }}</h2>
                        </div>
                        <div class="text-end">
                            <span class="small text-muted">Termasuk PPN</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold text-slate-900 mb-2">Deskripsi Buku</h5>
                        <div class="text-secondary lh-lg" style="font-size: 0.95rem;">
                            {!! nl2br(e($buku->deskripsi ?: 'Tidak ada deskripsi tersedia untuk buku ini.')) !!}
                        </div>
                    </div>

                    <div class="d-flex gap-3 flex-wrap mt-auto pt-3 border-top border-slate-200">
                        <form action="{{ route('cart.add', $buku) }}" method="POST" class="flex-grow-1" style="max-width: 320px;">
                            @csrf
                            <input type="hidden" name="return_url" value="{{ request()->getRequestUri() }}">
                            <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold d-flex align-items-center justify-content-center gap-2" @disabled($buku->stok <= 0)>
                                <i class="bi bi-cart-plus-fill fs-5"></i>
                                {{ $buku->stok > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                            </button>
                        </form>

                        <a href="{{ route('catalog') }}" class="btn btn-outline-secondary btn-lg d-flex align-items-center">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Katalog
                        </a>

                        @if (auth()->user()?->isAdmin())
                            <a href="{{ route('admin.books.edit', $buku) }}" class="btn btn-outline-dark btn-lg ms-auto" title="Edit di Panel Admin">
                                <i class="bi bi-pencil me-1"></i>Edit Buku
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
