@extends('layouts.admin')

@section('title', 'Edit Buku — Admin BukuKu')

@section('content')
    <main class="container my-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Buku</h4>
                <p class="text-muted small mb-0">Memperbarui rincian untuk: <em>{{ $buku->judul }}</em></p>
            </div>
            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Data Buku
            </a>
        </div>

        @include('admin.books._form', ['buku' => $buku])
    </main>
@endsection
