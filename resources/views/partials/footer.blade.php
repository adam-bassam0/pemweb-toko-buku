<footer class="modern-footer mt-auto">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="brand-icon-box" style="width: 32px; height: 32px;">
                        <i class="bi bi-book-half"></i>
                    </span>
                    <span class="h5 mb-0 text-white fw-bold">BukuKu</span>
                </div>
                <p class="small text-slate-400 mb-3" style="line-height: 1.6;">
                    Platform toko buku digital modern yang menyediakan ribuan pilihan buku terlengkap dengan kemudahan transaksi dan pengalaman membaca terbaik.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm btn-outline-secondary text-white rounded-circle p-2" style="width: 34px; height: 34px;"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-secondary text-white rounded-circle p-2" style="width: 34px; height: 34px;"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-secondary text-white rounded-circle p-2" style="width: 34px; height: 34px;"><i class="bi bi-facebook"></i></a>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Navigasi</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('catalog') }}">Katalog Buku</a></li>
                    <li class="mb-2"><a href="{{ route('cart.index') }}">Keranjang Belanja</a></li>
                    <li class="mb-2"><a href="{{ auth()->check() ? route('orders.index') : route('login') }}">Riwayat Pesanan</a></li>
                    <li class="mb-2"><a href="{{ auth()->check() ? route('logout') : route('login') }}">{{ auth()->check() ? 'Keluar Akun' : 'Masuk Akun' }}</a></li>
                    <li class="mb-2"><a href="{{ route('setup') }}">Database Assistant</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h6>Kategori Populer</h6>
                <ul class="list-unstyled small">
                    @foreach ($navKategori->take(5) as $fk)
                        <li class="mb-2">
                            <a href="{{ route('catalog', ['kategori' => $fk->slug]) }}">{{ $fk->nama }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="col-lg-3">
                <h6>Metode Pembayaran</h6>
                <p class="small text-slate-400 mb-3">Mendukung pembayaran digital instan dan transfer bank nasional.</p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-secondary-subtle text-dark border px-2 py-1">QRIS</span>
                    <span class="badge bg-secondary-subtle text-dark border px-2 py-1">BCA</span>
                    <span class="badge bg-secondary-subtle text-dark border px-2 py-1">Mandiri</span>
                </div>
            </div>
        </div>

        <hr class="border-secondary opacity-25 my-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-slate-400 gap-2">
            <div>&copy; {{ date('Y') }} BukuKu Store &mdash; Digital Bookstore. All rights reserved.</div>
            <div>Dirancang dengan antarmuka modern &amp; responsif</div>
        </div>
    </div>
</footer>
