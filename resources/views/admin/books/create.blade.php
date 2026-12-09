@extends('layouts.admin')

@section('title', 'Tambah Buku Baru — Admin BukuKu')

@section('content')
    <main class="container my-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-plus-circle-fill text-success me-2"></i>Tambah Buku Baru</h4>
                <p class="text-muted small mb-0">Isi formulir berikut untuk menambahkan buku baru ke katalog toko.</p>
            </div>
            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Data Buku
            </a>
        </div>

        @include('admin.books._form')
    </main>
@endsection
