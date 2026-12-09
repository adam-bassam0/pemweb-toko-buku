@extends('layouts.admin')

@section('title', 'Kelola Kategori — Admin BukuKu')

@section('content')
    <main class="container my-4 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-tags me-2 text-primary"></i>Manajemen Kategori Buku</h4>
                <p class="text-muted small mb-0">Kelola kategori untuk mengelompokkan koleksi buku di katalog toko.</p>
            </div>
            <button type="button" class="btn btn-success d-inline-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Tambah Kategori Baru</span>
            </button>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-md-4">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold">Total Kategori</div>
                            <h3 class="fw-bold text-slate-900 mb-0">{{ $kategori->count() }}</h3>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-tags-fill"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-4">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-semibold">Buku Tanpa Kategori</div>
                            <h3 class="fw-bold text-warning mb-0">{{ $totalTanpaKategori }}</h3>
                        </div>
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-journal-x"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-card shadow-sm mb-4">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="50" class="text-center">#</th>
                            <th width="220">Nama Kategori</th>
                            <th width="180">Slug URL</th>
                            <th>Deskripsi</th>
                            <th width="140" class="text-center">Jumlah Buku</th>
                            <th width="130" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategori as $kat)
                            <tr>
                                <td class="text-center text-muted small">{{ $loop->iteration }}</td>
                                <td><div class="fw-bold text-slate-900">{{ $kat->nama }}</div></td>
                                <td><code class="px-2 py-1 bg-light rounded text-primary small">{{ $kat->slug }}</code></td>
                                <td class="small text-muted">{{ $kat->deskripsi ?: '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1">{{ $kat->buku_count }} buku</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button
                                            type="button"
                                            class="btn btn-outline-warning btn-sm p-1 px-2 btn-edit-kategori"
                                            data-id="{{ $kat->id }}"
                                            data-nama="{{ $kat->nama }}"
                                            data-deskripsi="{{ $kat->deskripsi ?? '' }}"
                                            title="Edit Kategori"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <form action="{{ route('admin.categories.destroy', $kat) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ addslashes($kat->nama) }}?\n\nBuku yang berada dalam kategori ini tidak akan terhapus, melainkan menjadi Tanpa Kategori.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm p-1 px-2" title="Hapus Kategori">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-tags display-5 d-block mb-2 text-secondary"></i>
                                    Belum ada kategori buku. Klik <strong>Tambah Kategori Baru</strong> untuk membuatnya!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-labelledby="modalTambahKategoriLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-slate-900" id="modalTambahKategoriLabel">
                            <i class="bi bi-plus-circle me-1 text-success"></i>Tambah Kategori Baru
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="namaTambah" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="namaTambah" class="form-control" placeholder="Contoh: Novel Remaja" required maxlength="100">
                            <div class="form-text small">Slug URL akan dibuat secara otomatis dari nama kategori.</div>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsiTambah" class="form-label">Deskripsi Kategori</label>
                            <textarea name="deskripsi" id="deskripsiTambah" class="form-control" rows="3" placeholder="Deskripsi singkat jenis buku dalam kategori ini..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success fw-bold"><i class="bi bi-check-lg me-1"></i>Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditKategori" tabindex="-1" aria-labelledby="modalEditKategoriLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="" method="POST" id="formEditKategori">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-slate-900" id="modalEditKategoriLabel">
                            <i class="bi bi-pencil-square me-1 text-warning"></i>Edit Kategori
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editNama" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="editNama" class="form-control" required maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label for="editDeskripsi" class="form-label">Deskripsi Kategori</label>
                            <textarea name="deskripsi" id="editDeskripsi" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning fw-bold"><i class="bi bi-check-lg me-1"></i>Perbarui Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEdit = new bootstrap.Modal(document.getElementById('modalEditKategori'));
            const formEdit = document.getElementById('formEditKategori');

            document.querySelectorAll('.btn-edit-kategori').forEach(function (button) {
                button.addEventListener('click', function () {
                    formEdit.action = '{{ url('/admin/kategori') }}/' + this.getAttribute('data-id');
                    document.getElementById('editNama').value = this.getAttribute('data-nama');
                    document.getElementById('editDeskripsi').value = this.getAttribute('data-deskripsi');
                    modalEdit.show();
                });
            });
        });
    </script>
@endpush
