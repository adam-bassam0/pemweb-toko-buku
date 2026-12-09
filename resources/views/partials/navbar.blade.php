@php
    $navUser = auth()->user();
@endphp

<div class="promo-top-bar d-none d-sm-block">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="mx-auto">
            <span>✨ Flash Sale Pembaca: Dapatkan potongan harga s.d 20% &amp; Bebas Ongkir se-Indonesia!</span>
            <a href="{{ route('catalog') }}">Jelajahi Sekarang &rarr;</a>
        </div>
        <button type="button" class="btn-close btn-close-white p-1" style="font-size: 0.65rem;" onclick="this.closest('.promo-top-bar').style.display='none';"></button>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('catalog') }}">
            <span class="brand-icon-box">
                <i class="bi bi-book-half"></i>
            </span>
            <span class="fw-bold tracking-tight">BukuKu</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalog') ? 'active' : '' }}" href="{{ route('catalog') }}">
                        <i class="bi bi-house me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-grid me-1"></i>Kategori
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark bg-dark border-secondary shadow-lg">
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('catalog') }}">
                                <i class="bi bi-collection me-2 text-warning"></i>Semua Buku
                            </a>
                        </li>
                        @if ($navKategori->isNotEmpty())
                            <li><hr class="dropdown-divider border-secondary"></li>
                            @foreach ($navKategori as $nk)
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('catalog', ['kategori' => $nk->slug]) }}">
                                        <i class="bi bi-tag-fill me-2 text-info small"></i>{{ $nk->nama }}
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                <li class="nav-item">
                    <a class="nav-link nav-cart-btn d-inline-flex align-items-center {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart3 me-1"></i>Keranjang
                        <span class="badge rounded-pill bg-warning text-dark ms-2 fw-bold">{{ $jumlahCart }}</span>
                    </a>
                </li>

                @if ($navUser?->isAdmin())
                    <li class="nav-item">
                        <a class="btn btn-sm btn-outline-warning d-inline-flex align-items-center" href="{{ route('admin.books.index') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                        </a>
                    </li>
                @endif

                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                {{ strtoupper(substr($navUser->nama, 0, 1)) }}
                            </span>
                            <span class="d-none d-sm-inline fw-semibold">{{ explode(' ', $navUser->nama)[0] }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="min-width: 220px;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold text-dark">{{ $navUser->nama }}</div>
                                <div class="small text-muted text-truncate">{{ $navUser->email }}</div>
                                <span class="badge bg-secondary-subtle text-secondary border mt-1">
                                    <i class="bi bi-shield-check me-1"></i>{{ ucfirst($navUser->role) }}
                                </span>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('orders.index') }}">
                                    <i class="bi bi-receipt me-2 text-primary"></i>Pesanan Saya
                                </a>
                            </li>
                            @if ($navUser->isAdmin())
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('admin.books.index') }}">
                                        <i class="bi bi-speedometer2 me-2 text-warning"></i>Dashboard Admin
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('admin.categories.index') }}">
                                        <i class="bi bi-tags me-2 text-info"></i>Kelola Kategori
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('setup') }}">
                                    <i class="bi bi-database-check me-2 text-success"></i>Database Assistant
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="px-2 mb-1">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-1">
                                        <i class="bi bi-box-arrow-right"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-primary px-3 text-white" href="{{ route('register') }}">
                            Daftar Akun
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="mobile-bottom-nav d-md-none">
    <a href="{{ route('catalog') }}" class="mobile-bottom-nav-item {{ request()->routeIs('catalog') ? 'active' : '' }}">
        <i class="bi bi-house-door"></i>
        <span>Beranda</span>
    </a>
    <a href="{{ route('catalog') }}#katalog" class="mobile-bottom-nav-item">
        <i class="bi bi-grid"></i>
        <span>Kategori</span>
    </a>
    <a href="{{ route('cart.index') }}" class="mobile-bottom-nav-item {{ request()->routeIs('cart.*') ? 'active' : '' }}">
        <i class="bi bi-cart3"></i>
        <span>Keranjang</span>
        @if ($jumlahCart > 0)
            <span class="mobile-cart-badge">{{ $jumlahCart }}</span>
        @endif
    </a>
    <a href="{{ route('orders.index') }}" class="mobile-bottom-nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
        <i class="bi bi-receipt"></i>
        <span>Pesanan</span>
    </a>
    @auth
        <a href="{{ auth()->user()->isAdmin() ? route('admin.books.index') : route('orders.index') }}" class="mobile-bottom-nav-item">
            <i class="bi bi-person-circle"></i>
            <span>Akun</span>
        </a>
    @else
        <a href="{{ route('login') }}" class="mobile-bottom-nav-item {{ request()->routeIs('login', 'register') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-right"></i>
            <span>Masuk</span>
        </a>
    @endauth
</div>

@if (session('success') || session('danger') || session('warning') || session('info'))
    <div class="container mt-3">
        @foreach (['success', 'danger', 'warning', 'info'] as $type)
            @if (session($type))
                <div class="alert alert-{{ $type }} alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center" role="alert">
                    <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                    <div>{{ session($type) }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
        @endforeach
    </div>
@endif

@if (session('cart_toast'))
    @php($cartToast = session('cart_toast'))
    <div class="toast-container-fixed">
        <div class="toast toast-modern show" role="alert" aria-live="assertive" aria-atomic="true" id="cartSuccessToast">
            <div class="toast-header bg-success text-white">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong class="me-auto">{{ $cartToast['title'] }}</strong>
                <small class="text-white-50">Baru saja</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body p-3">
                <p class="small text-slate-700 mb-2">{{ $cartToast['text'] }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">Total: <strong>{{ $cartToast['total'] }} buku</strong></span>
                    <a href="{{ route('cart.index') }}" class="btn btn-primary btn-sm px-3 fw-bold">
                        <i class="bi bi-cart3 me-1"></i>Lihat Keranjang
                    </a>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toastEl = document.getElementById('cartSuccessToast');
                if (toastEl) {
                    setTimeout(() => {
                        bootstrap.Toast.getOrCreateInstance(toastEl).hide();
                    }, 5000);
                }
            });
        </script>
    @endpush
@endif
