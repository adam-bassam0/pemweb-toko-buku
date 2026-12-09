@extends('layouts.admin')

@section('title', 'Manajemen Buku — Admin BukuKu')

@section('content')
    <main class="container my-4 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-speedometer2 me-2 text-primary"></i>Manajemen Data Buku</h4>
                <p class="text-muted small mb-0">Kelola katalog inventaris buku toko online BukuKu.</p>
            </div>
            <a href="{{ route('admin.books.create') }}" class="btn btn-success d-inline-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Tambah Buku Baru</span>
            </a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold">Total Judul</div>
                            <h3 class="fw-bold text-slate-900 mb-0">{{ $totalBukuCount }}</h3>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-book-fill"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold">Total Fisik Stok</div>
                            <h3 class="fw-bold text-slate-900 mb-0">{{ number_format($totalStokSum, 0, ',', '.') }}</h3>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-box-seam-fill"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold">Stok Rendah (&le; 5)</div>
                            <h3 class="fw-bold text-danger mb-0">{{ $totalStokRendah }}</h3>
                        </div>
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-triangle-fill"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold">Total Kategori</div>
                            <h3 class="fw-bold text-slate-900 mb-0">{{ $totalKategoriCount }}</h3>
                        </div>
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-tags-fill"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
            <form action="{{ route('admin.books.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="cari" class="form-control border-start-0 ps-0" placeholder="Cari judul buku atau penulis..." value="{{ $searchJudul }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select" onchange="this.form.submit()">
                        <option value="0">Semua Kategori</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat->id }}" @selected($kategoriFilter === $kat->id)>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                    @if ($kategoriFilter > 0 || $searchJudul !== '')
                        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary" title="Hapus filter"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-card shadow-sm mb-4">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="50" class="text-center">#</th>
                            <th width="70" class="text-center">Cover</th>
                            <th>Judul &amp; Penulis</th>
                            <th width="150">Kategori</th>
                            <th>Penerbit</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Stok</th>
                            <th width="130" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku as $item)
                            <tr>
                                <td class="text-center text-muted small">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    <img src="{{ $item->cover ?: 'https://via.placeholder.com/55x70?text=N/A' }}" class="cover-thumb" alt="Cover" onerror="this.src='https://via.placeholder.com/55x70?text=N/A'">
                                </td>
                                <td>
                                    <div class="fw-bold text-slate-900">{{ $item->judul }}</div>
                                    <div class="small text-muted"><i class="bi bi-person me-1"></i>{{ $item->penulis }}</div>
                                </td>
                                <td>
                                    @if ($item->kategori)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $item->kategori->nama }}</span>
                                    @else
                                        <span class="badge bg-light text-muted border">Tanpa Kategori</span>
                                    @endif
                                </td>
                                <td class="small text-slate-600">{{ $item->penerbit }}</td>
                                <td class="text-end fw-semibold text-slate-900 text-nowrap">Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if ($item->stok > 10)
                                        <span class="badge bg-success-subtle text-success">{{ $item->stok }}</span>
                                    @elseif ($item->stok > 0)
                                        <span class="badge bg-warning-subtle text-warning">{{ $item->stok }}</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Habis</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.books.edit', $item) }}" class="btn btn-outline-warning btn-sm p-1 px-2" title="Edit Buku">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.books.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku {{ addslashes($item->judul) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm p-1 px-2" title="Hapus Buku">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox display-5 d-block mb-2 text-secondary"></i>
                                    Tidak ada data buku yang sesuai filter. <a href="{{ route('admin.books.create') }}" class="fw-semibold">Tambahkan buku baru!</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="small text-muted">
            Menampilkan <strong>{{ $buku->count() }}</strong> dari total <strong>{{ $totalBukuCount }}</strong> buku.
        </div>
    </main>
@endsection
