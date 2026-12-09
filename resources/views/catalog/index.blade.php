@extends('layouts.app')

@section('title', 'BukuKu — Toko Buku Digital & Inspirasi Bacaan Pilihan')

@section('content')
    <section class="hero-section text-center">
        <div class="container position-relative" style="z-index: 2;">
            <div class="hero-badge mb-3">
                <i class="bi bi-stars text-warning"></i>
                <span>Toko Buku Digital Terpercaya #1</span>
            </div>
            <h1 class="mb-3">Jelajahi Inspirasi, Beli Buku Berkualitas</h1>
            <p class="lead text-white-50 mx-auto mb-4" style="max-width: 640px; font-size: 1.05rem;">
                Temukan lebih dari {{ $totalSemuaBuku }} judul buku pilihan mulai dari best-seller, sastra, bisnis, manga, hingga buku pelajaran dengan harga ramah kantong.
            </p>

            <div class="hero-search-box">
                <form action="{{ route('catalog') }}#katalog" method="GET" class="d-flex align-items-center">
                    @if ($kategoriAktif)
                        <input type="hidden" name="kategori" value="{{ $kategoriAktif->slug }}">
                    @endif
                    @if ($urutkan !== 'terbaru')
                        <input type="hidden" name="urutkan" value="{{ $urutkan }}">
                    @endif
                    <i class="bi bi-search text-white-50 ms-3 fs-5"></i>
                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="{{ $kategoriAktif ? 'Cari dalam '.$kategoriAktif->nama.'...' : 'Cari judul buku, penulis, atau kata kunci...' }}"
                        value="{{ $kataCari }}"
                        autocomplete="off"
                    >
                    <button class="btn btn-search me-1" type="submit">Cari Buku</button>
                    @if ($kataCari !== '' || $kategoriAktif)
                        <a href="{{ route('catalog') }}" class="btn btn-link text-white-50 p-2 me-1" title="Hapus pencarian">
                            <i class="bi bi-x-circle-fill fs-5"></i>
                        </a>
                    @endif
                </form>
            </div>

            <div class="popular-tags-wrapper">
                <span class="small text-white-50"><i class="bi bi-fire text-warning me-1"></i>Pencarian Populer:</span>
                <a href="{{ route('catalog', ['cari' => 'Atomic Habits']) }}" class="popular-tag-chip">#AtomicHabits</a>
                <a href="{{ route('catalog', ['kategori' => 'komik-manga']) }}" class="popular-tag-chip">#OnePiece</a>
                <a href="{{ route('catalog', ['cari' => 'Harry Potter']) }}" class="popular-tag-chip">#HarryPotter</a>
                <a href="{{ route('catalog', ['cari' => 'Filosofi Teras']) }}" class="popular-tag-chip">#FilosofiTeras</a>
                <a href="{{ route('catalog', ['kategori' => 'pelajaran-sains']) }}" class="popular-tag-chip">#Sains</a>
                <a href="{{ route('catalog', ['kategori' => 'anak-anak']) }}" class="popular-tag-chip">#TheLittlePrince</a>
            </div>
        </div>
    </section>

    <section class="trust-bar d-none d-md-block">
        <div class="container">
            <div class="row g-4 justify-content-between">
                <div class="col-md-3">
                    <div class="trust-item">
                        <div class="trust-icon"><i class="bi bi-book"></i></div>
                        <div class="trust-text">
                            <h6>{{ $totalSemuaBuku }}+ Koleksi Buku</h6>
                            <p>Koleksi judul terlengkap &amp; update</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="trust-item">
                        <div class="trust-icon"><i class="bi bi-lightning-charge"></i></div>
                        <div class="trust-text">
                            <h6>Pengiriman Cepat</h6>
                            <p>Packing tebal &amp; aman sampai tujuan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="trust-item">
                        <div class="trust-icon"><i class="bi bi-qr-code-scan"></i></div>
                        <div class="trust-text">
                            <h6>QRIS &amp; Transfer Bank</h6>
                            <p>Bayar instan bebas ribet</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="trust-item">
                        <div class="trust-icon"><i class="bi bi-shield-check"></i></div>
                        <div class="trust-text">
                            <h6>100% Original</h6>
                            <p>Jaminan buku asli resmi penerbit</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="category-filter-section py-3" id="katalog">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold small text-muted text-uppercase" style="letter-spacing: 0.05em;">
                        <i class="bi bi-grid-fill me-1 text-primary"></i>Kategori Pilihan
                    </span>
                    @if ($kategoriAktif)
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $kategoriAktif->nama }}</span>
                    @endif
                </div>

                @if ($kategoriAktif || $kataCari !== '')
                    <a href="{{ route('catalog') }}" class="small text-danger fw-semibold text-decoration-none">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Hapus Semua Filter
                    </a>
                @endif
            </div>

            <div class="category-pills-container d-flex flex-nowrap overflow-x-auto gap-2 pb-1">
                @php
                    $allQuery = array_filter([
                        'cari' => $kataCari !== '' ? $kataCari : null,
                        'urutkan' => $urutkan !== 'terbaru' ? $urutkan : null,
                    ]);
                @endphp
                <a href="{{ route('catalog', $allQuery) }}#katalog" class="category-pill {{ ! $kategoriAktif ? 'active' : '' }}">
                    <i class="bi bi-collection"></i>
                    <span>Semua Koleksi</span>
                    <span class="badge rounded-pill ms-1 bg-secondary-subtle text-dark">{{ $totalSemuaBuku }}</span>
                </a>

                @foreach ($daftarKategori as $kat)
                    @php
                        $isActive = $kategoriAktif && $kategoriAktif->id === $kat->id;
                        $linkQuery = array_filter([
                            'kategori' => $kat->slug,
                            'cari' => $kataCari !== '' ? $kataCari : null,
                            'urutkan' => $urutkan !== 'terbaru' ? $urutkan : null,
                        ]);
                    @endphp
                    <a href="{{ route('catalog', $linkQuery) }}#katalog" class="category-pill {{ $isActive ? 'active' : '' }}">
                        <i class="bi {{ $kat->icon() }}"></i>
                        <span>{{ $kat->nama }}</span>
                        <span class="badge rounded-pill ms-1 {{ $isActive ? 'bg-warning text-dark' : 'bg-secondary-subtle text-dark' }}">
                            {{ $kat->buku_count }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <main class="container my-5 flex-grow-1">
        @if ($kategoriAktif || $kataCari !== '')
            <div class="alert bg-white border border-slate-200 shadow-sm rounded-4 d-flex align-items-center justify-content-between p-3 mb-4 flex-wrap gap-2" role="alert">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-inline-flex p-2 rounded-3 bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-funnel-fill fs-5"></i>
                    </div>
                    <div>
                        @if ($kategoriAktif && $kataCari !== '')
                            <div class="fw-bold text-dark">Hasil Pencarian "{{ $kataCari }}"</div>
                            <div class="small text-muted">Kategori: {{ $kategoriAktif->nama }} &bull; Ditemukan {{ $buku->count() }} buku</div>
                        @elseif ($kategoriAktif)
                            <div class="fw-bold text-dark">Koleksi: {{ $kategoriAktif->nama }}</div>
                            <div class="small text-muted">{{ $kategoriAktif->deskripsi ?: 'Ditemukan '.$buku->count().' buku' }}</div>
                        @else
                            <div class="fw-bold text-dark">Hasil Pencarian "{{ $kataCari }}"</div>
                            <div class="small text-muted">Ditemukan {{ $buku->count() }} buku sesuai kata kunci</div>
                        @endif
                    </div>
                </div>
                <a href="{{ route('catalog') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>Hapus Filter
                </a>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div class="small text-muted">
                Menampilkan <strong class="text-slate-900">{{ $buku->count() }}</strong> judul buku pilihan
            </div>

            <form action="{{ route('catalog') }}#katalog" method="GET" class="d-flex align-items-center gap-2">
                @if ($kategoriAktif)
                    <input type="hidden" name="kategori" value="{{ $kategoriAktif->slug }}">
                @endif
                @if ($kataCari !== '')
                    <input type="hidden" name="cari" value="{{ $kataCari }}">
                @endif
                <label for="urutkanSelect" class="small text-muted text-nowrap mb-0 d-none d-sm-inline">Urutkan:</label>
                <select name="urutkan" id="urutkanSelect" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                    <option value="terbaru" @selected($urutkan === 'terbaru')>✨ Terbaru</option>
                    <option value="termurah" @selected($urutkan === 'termurah')>🏷️ Harga: Terendah</option>
                    <option value="termahal" @selected($urutkan === 'termahal')>💎 Harga: Tertinggi</option>
                    <option value="abjad" @selected($urutkan === 'abjad')>🔤 Judul: A &ndash; Z</option>
                </select>
            </form>
        </div>

        @if ($buku->isNotEmpty())
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach ($buku as $item)
                    @php
                        $hargaJual = (float) $item->harga;
                        $ratingVal = number_format(4.7 + (($item->id % 3) * 0.1), 1);
                        $ulasanCnt = 40 + (($item->id * 7) % 110);
                        $quickView = [
                            'id' => $item->id,
                            'judul' => $item->judul,
                            'penulis' => $item->penulis,
                            'penerbit' => $item->penerbit,
                            'harga' => (float) $item->harga,
                            'stok' => $item->stok,
                            'deskripsi' => $item->deskripsi,
                            'cover' => $item->cover,
                            'nama_kategori' => $item->kategori?->nama,
                        ];
                    @endphp
                    <div class="col">
                        <div class="book-card">
                            <div class="book-card-image-wrapper">
                                <a href="{{ route('books.show', $item) }}">
                                    <img
                                        src="{{ $item->cover ?: 'https://via.placeholder.com/300x400?text=No+Cover' }}"
                                        alt="Cover {{ $item->judul }}"
                                        loading="lazy"
                                        onerror="this.src='https://via.placeholder.com/300x400?text=No+Cover'"
                                    >
                                </a>

                                @if ($item->kategori)
                                    <a href="{{ route('catalog', ['kategori' => $item->kategori->slug]) }}" class="card-badge-category text-decoration-none">
                                        <i class="bi bi-tag-fill me-1"></i>{{ $item->kategori->nama }}
                                    </a>
                                @endif

                                @if ($item->stok <= 0)
                                    <span class="card-badge-stock-out">Stok Habis</span>
                                @endif

                                <button type="button" class="quick-view-btn" onclick='openQuickView(@json($quickView))'>
                                    <i class="bi bi-eye me-1"></i>Pratinjau Cepat
                                </button>
                            </div>

                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="rating-badge">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <span>{{ $ratingVal }}</span>
                                    </span>
                                    <span class="text-muted small" style="font-size: 0.73rem;">({{ $ulasanCnt }} ulasan)</span>
                                </div>

                                <h6 class="card-title">
                                    <a href="{{ route('books.show', $item) }}" class="text-slate-900 text-decoration-none">{{ $item->judul }}</a>
                                </h6>
                                <div class="author-text">
                                    <i class="bi bi-person me-1"></i>{{ $item->penulis }}
                                </div>
                                <div class="publisher-text">
                                    <i class="bi bi-building me-1"></i>{{ $item->penerbit }}
                                </div>

                                <div class="price-row">
                                    <div>
                                        <div class="d-flex align-items-baseline">
                                            <div class="price-tag">Rp {{ number_format($hargaJual, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                    <div>
                                        @if ($item->stok > 10)
                                            <span class="badge bg-success-subtle text-success small">Stok {{ $item->stok }}</span>
                                        @elseif ($item->stok > 0)
                                            <span class="badge bg-warning-subtle text-warning small">Sisa {{ $item->stok }}</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger small">Habis</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="card-actions">
                                    <a href="{{ route('books.show', $item) }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center justify-content-center">
                                        <i class="bi bi-info-circle me-1"></i>Detail
                                    </a>
                                    <form action="{{ route('cart.add', $item) }}" method="POST" class="m-0">
                                        @csrf
                                        <input type="hidden" name="return_url" value="{{ request()->getRequestUri() }}">
                                        <button
                                            type="submit"
                                            class="btn btn-warning btn-sm d-flex align-items-center justify-content-center px-3"
                                            @disabled($item->stok <= 0)
                                            title="{{ $item->stok > 0 ? 'Tambah ke Keranjang' : 'Stok habis' }}"
                                        >
                                            <i class="bi bi-cart-plus-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 text-center py-5 my-4 bg-white">
                <div class="card-body">
                    <div class="d-inline-flex p-4 rounded-circle bg-light text-muted mb-3">
                        <i class="bi bi-inbox display-3 text-secondary"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Buku Tidak Ditemukan</h4>
                    <p class="text-muted mb-4 mx-auto" style="max-width: 480px;">
                        @if ($kategoriAktif)
                            Belum ada koleksi buku untuk kategori <strong>"{{ $kategoriAktif->nama }}"</strong>.
                        @else
                            Kata kunci yang Anda cari tidak cocok dengan koleksi yang tersedia. Coba gunakan kata kunci lain atau lihat seluruh katalog.
                        @endif
                    </p>
                    <a href="{{ route('catalog') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i>Lihat Semua Koleksi Buku
                    </a>
                </div>
            </div>
        @endif

        <section class="mt-5 pt-4">
            <div class="card border-0 rounded-4 overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #ffffff;">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-7">
                            <span class="badge bg-warning text-dark mb-2 font-monospace">KLUB PEMBACA</span>
                            <h3 class="fw-bold mb-2">Dapatkan Rekomendasi Buku &amp; Promo Menarik</h3>
                            <p class="text-white-50 small mb-0">Daftarkan email Anda untuk menerima info buku terbaru, resensi pilihan, dan voucher diskon khusus setiap minggunya.</p>
                        </div>
                        <div class="col-lg-5">
                            <form onsubmit="alert('Terima kasih! Anda telah terdaftar dalam Klub Pembaca BukuKu.'); return false;" class="d-flex gap-2">
                                <input type="email" class="form-control" placeholder="Masukkan alamat email Anda..." required>
                                <button type="submit" class="btn btn-warning fw-bold text-nowrap px-3">Langganan</button>
                            </form>
                            <div class="small text-white-50 mt-2" style="font-size: 0.75rem;">
                                <i class="bi bi-shield-lock me-1"></i>Kami menjaga privasi Anda. Bebas spam.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-5">
            <div class="text-center mb-4">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2">TESTIMONI</span>
                <h4 class="fw-bold text-slate-900">Kata Para Pembaca BukuKu</h4>
                <p class="text-muted small">Pengalaman nyata dari ribuan pelanggan di seluruh Indonesia</p>
            </div>
            <div class="row g-3">
                @foreach ([
                    ['text' => 'Buku sampai hanya dalam 1 hari! Pengemasan bubble wrap-nya sangat tebal dan buku dalam kondisi segel rapat 100% original.', 'initial' => 'RS', 'name' => 'Rina S.', 'city' => 'Bandung', 'color' => 'primary'],
                    ['text' => 'Koleksinya sangat lengkap, dari komik One Piece sampai novel klasik Buru karya Pramoedya ada semua. Web-nya juga sangat responsif dan enteng.', 'initial' => 'DP', 'name' => 'Dimas Pratama', 'city' => 'Jakarta', 'color' => 'success'],
                    ['text' => 'Sistem checkout dan bayar pakai QRIS cepat banget. Tinggal scan langsung lunas tanpa konfirmasi manual berbelit-belit. Sangat direkomendasikan!', 'initial' => 'FM', 'name' => 'Farhan M.', 'city' => 'Surabaya', 'color' => 'warning'],
                ] as $testimoni)
                    <div class="col-md-4">
                        <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100">
                            <div class="d-flex text-warning mb-2">
                                @for ($i = 0; $i < 5; $i++)
                                    <i class="bi bi-star-fill"></i>
                                @endfor
                            </div>
                            <p class="small text-slate-700 mb-3" style="line-height: 1.6;">"{{ $testimoni['text'] }}"</p>
                            <div class="d-flex align-items-center gap-2 mt-auto">
                                <div class="rounded-circle bg-{{ $testimoni['color'] }} {{ $testimoni['color'] === 'warning' ? 'text-dark' : 'text-white' }} d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.8rem;">{{ $testimoni['initial'] }}</div>
                                <div>
                                    <div class="fw-bold small text-slate-900">{{ $testimoni['name'] }}</div>
                                    <div class="text-muted" style="font-size: 0.7rem;">Verified Buyer &bull; {{ $testimoni['city'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    <div class="modal fade" id="modalQuickView" tabindex="-1" aria-labelledby="modalQuickViewLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-2" id="qvKategori">Kategori</span>
                    <h5 class="modal-title fw-bold text-slate-900" id="modalQuickViewLabel">Pratinjau Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-5 text-center">
                            <div class="rounded-3 overflow-hidden shadow-sm border bg-slate-50 p-2 mx-auto" style="max-width: 240px;">
                                <img id="qvCover" src="" alt="Cover Buku" class="img-fluid rounded" style="max-height: 320px; object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <h4 class="fw-bold text-slate-900 mb-2" id="qvJudul">Judul Buku</h4>
                            <div class="small text-muted mb-2">
                                <div><i class="bi bi-person me-1"></i>Penulis: <strong id="qvPenulis" class="text-slate-800"></strong></div>
                                <div><i class="bi bi-building me-1"></i>Penerbit: <strong id="qvPenerbit" class="text-slate-800"></strong></div>
                            </div>
                            <div class="my-3 p-3 bg-slate-50 rounded-3 border">
                                <div class="small text-muted">Harga Satuan</div>
                                <h3 class="fw-bold text-primary mb-0" id="qvHarga">Rp 0</h3>
                                <span class="badge bg-success-subtle text-success mt-1" id="qvStok">Stok Tersedia</span>
                            </div>
                            <div class="small text-secondary mb-3 lh-base" id="qvDeskripsi" style="max-height: 120px; overflow-y: auto;">Deskripsi...</div>

                            <div class="d-flex gap-2">
                                <form action="" method="POST" class="flex-grow-1" id="qvFormCart">
                                    @csrf
                                    <input type="hidden" name="return_url" value="{{ request()->getRequestUri() }}">
                                    <button type="submit" class="btn btn-warning w-100 fw-bold d-flex align-items-center justify-content-center gap-2">
                                        <i class="bi bi-cart-plus-fill"></i>Tambah ke Keranjang
                                    </button>
                                </form>
                                <a href="#" id="qvDetailLink" class="btn btn-outline-secondary">Detail Penuh</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openQuickView(buku) {
            document.getElementById('qvJudul').innerText = buku.judul || '-';
            document.getElementById('qvPenulis').innerText = buku.penulis || '-';
            document.getElementById('qvPenerbit').innerText = buku.penerbit || '-';
            document.getElementById('qvKategori').innerText = buku.nama_kategori || 'Umum';
            document.getElementById('qvHarga').innerText = 'Rp ' + Number(buku.harga).toLocaleString('id-ID');
            document.getElementById('qvCover').src = buku.cover || 'https://via.placeholder.com/300x400?text=No+Cover';
            document.getElementById('qvDeskripsi').innerText = buku.deskripsi || 'Tidak ada deskripsi.';
            document.getElementById('qvDetailLink').href = '{{ url('/buku') }}/' + buku.id;
            document.getElementById('qvFormCart').action = '{{ url('/keranjang/tambah') }}/' + buku.id;

            const stokEl = document.getElementById('qvStok');
            if (Number(buku.stok) > 0) {
                stokEl.className = 'badge bg-success-subtle text-success mt-1';
                stokEl.innerText = 'Stok Tersedia (' + buku.stok + ' unit)';
            } else {
                stokEl.className = 'badge bg-danger-subtle text-danger mt-1';
                stokEl.innerText = 'Stok Habis';
            }

            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalQuickView')).show();
        }
    </script>
@endpush
