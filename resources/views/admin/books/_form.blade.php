@php
    $editing = isset($buku);
    $action = $editing ? route('admin.books.update', $buku) : route('admin.books.store');
@endphp

<form action="{{ $action }}" method="POST">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
                <h5 class="fw-bold text-slate-900 mb-4 pb-2 border-bottom">Informasi Dasar Buku</h5>

                <div class="mb-4">
                    <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" name="judul" id="judul" class="form-control form-control-lg fs-6" placeholder="Contoh: Laskar Pelangi" value="{{ old('judul', $buku->judul ?? '') }}" required maxlength="150" @if (! $editing) autofocus @endif>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="kategori_id" class="form-label mb-0">Kategori Buku</label>
                        <a href="{{ route('admin.categories.index') }}" class="small text-primary text-decoration-none" target="_blank">
                            <i class="bi bi-plus-circle me-1"></i>Kelola Kategori
                        </a>
                    </div>
                    <select name="kategori_id" id="kategori_id" class="form-select">
                        <option value="">-- Pilih Kategori (Opsional) --</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat->id }}" @selected((int) old('kategori_id', $buku->kategori_id ?? 0) === $kat->id)>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="penulis" class="form-label">Penulis <span class="text-danger">*</span></label>
                        <input type="text" name="penulis" id="penulis" class="form-control" placeholder="Contoh: Andrea Hirata" value="{{ old('penulis', $buku->penulis ?? '') }}" required maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label for="penerbit" class="form-label">Penerbit <span class="text-danger">*</span></label>
                        <input type="text" name="penerbit" id="penerbit" class="form-control" placeholder="Contoh: Bentang Pustaka" value="{{ old('penerbit', $buku->penerbit ?? '') }}" required maxlength="100">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="harga" class="form-label">Harga Satuan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="harga" id="harga" class="form-control" placeholder="89000" value="{{ old('harga', $buku->harga ?? '') }}" required min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="stok" class="form-label">Jumlah Stok <span class="text-danger">*</span></label>
                        <input type="number" name="stok" id="stok" class="form-control" placeholder="10" value="{{ old('stok', $buku->stok ?? '') }}" required min="0">
                    </div>
                </div>

                <div class="mb-2">
                    <label for="deskripsi" class="form-label">Sinopsis / Deskripsi Buku</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="5" placeholder="Tuliskan gambaran ringkas mengenai isi buku...">{{ old('deskripsi', $buku->deskripsi ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-bold text-slate-900 mb-3 pb-2 border-bottom">Gambar Sampul</h5>

                <div class="mb-3">
                    <label for="cover" class="form-label">URL Gambar Cover</label>
                    <input type="url" name="cover" id="cover" class="form-control" placeholder="https://domain.com/cover.jpg" value="{{ old('cover', $buku->cover ?? '') }}" oninput="updateCoverPreview(this.value)">
                    <div class="form-text small">Masukkan tautan langsung gambar cover dari web.</div>
                </div>

                <div class="text-center p-3 bg-slate-50 rounded-3 border border-slate-200">
                    <div class="small text-muted mb-2 fw-semibold">Pratinjau Cover:</div>
                    <div class="d-flex align-items-center justify-content-center bg-white rounded-3 border overflow-hidden mx-auto shadow-xs" style="width: 140px; height: 190px;">
                        <img id="coverPreview" src="{{ old('cover', $buku->cover ?? '') ?: 'https://via.placeholder.com/140x190?text=No+Cover' }}" alt="Pratinjau Cover" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/140x190?text=No+Cover'">
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <button type="submit" class="btn {{ $editing ? 'btn-warning' : 'btn-success' }} btn-lg w-100 fw-bold d-flex align-items-center justify-content-center gap-2 mb-2">
                    <i class="bi bi-floppy-fill"></i>{{ $editing ? 'Perbarui Data Buku' : 'Simpan Buku Baru' }}
                </button>
                <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary w-100">Batal</a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
    <script>
        function updateCoverPreview(url) {
            const preview = document.getElementById('coverPreview');
            preview.src = (url && url.trim() !== '') ? url.trim() : 'https://via.placeholder.com/140x190?text=No+Cover';
        }
    </script>
@endpush
