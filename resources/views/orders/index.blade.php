@extends('layouts.app')

@section('title', 'Pesanan Saya — BukuKu')

@section('content')
    @php
        $warnaStatus = [
            'pending' => 'bg-warning-subtle text-warning border border-warning-subtle',
            'dibayar' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            'dikirim' => 'bg-primary-subtle text-primary border border-primary-subtle',
            'selesai' => 'bg-success-subtle text-success border border-success-subtle',
            'batal' => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        ];
    @endphp

    <main class="container my-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-receipt me-2 text-primary"></i>Riwayat Pesanan Saya</h2>
                <p class="text-muted mb-0">Lihat status transaksi dan rincian pesanan buku Anda.</p>
            </div>
            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">
                <i class="bi bi-compass me-1"></i>Jelajahi Buku Lain
            </a>
        </div>

        @if ($daftarPesanan->isEmpty())
            <div class="card border-0 shadow-sm rounded-4 text-center py-5 bg-white">
                <div class="card-body">
                    <div class="d-inline-flex p-4 rounded-circle bg-light text-muted mb-3">
                        <i class="bi bi-receipt-cutoff display-3 text-secondary"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Belum Ada Riwayat Pesanan</h4>
                    <p class="text-muted mb-4 mx-auto" style="max-width: 450px;">
                        Anda belum pernah membuat pesanan buku di BukuKu. Yuk, temukan bacaan seru sekarang!
                    </p>
                    <a href="{{ route('catalog') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-compass me-1"></i>Mulai Berbelanja
                    </a>
                </div>
            </div>
        @else
            @foreach ($daftarPesanan as $pesanan)
                @php($pembayaran = $pesanan->pembayaran)
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                    <div class="p-4 bg-slate-50 border-bottom border-slate-200 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="fw-bold text-slate-900 fs-5">Pesanan #{{ $pesanan->id }}</span>
                            <span class="text-muted small">&bull; {{ $pesanan->created_at?->format('d M Y, H:i') }}</span>
                            @if ($pembayaran?->metode)
                                <span class="badge bg-white border text-dark ms-1">
                                    <i class="bi {{ $pembayaran->metode === 'qris' ? 'bi-qr-code' : 'bi-bank' }} me-1 text-primary"></i>
                                    {{ $pembayaran->metode === 'qris' ? 'QRIS' : 'Transfer Bank' }}
                                </span>
                            @endif
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge {{ $warnaStatus[$pesanan->status] ?? 'bg-secondary-subtle' }} py-2 px-3">
                                Status: {{ ucfirst($pesanan->status) }}
                            </span>

                            @if ($pembayaran?->status === 'lunas')
                                <span class="badge bg-success-subtle text-success border border-success-subtle py-2 px-3">
                                    <i class="bi bi-check-circle me-1"></i>Lunas
                                </span>
                                <a href="{{ route('payments.show', $pesanan) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-file-earmark-text me-1"></i>Lihat Bukti
                                </a>
                            @elseif ($pembayaran?->metode)
                                <a href="{{ route('payments.show', $pesanan) }}" class="btn btn-warning btn-sm fw-bold">
                                    <i class="bi bi-credit-card me-1"></i>Bayar Sekarang
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-modern align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Judul Buku</th>
                                        <th class="text-end">Harga Satuan</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pesanan->detail as $item)
                                        <tr>
                                            <td><div class="fw-semibold text-slate-900">{{ $item->judul }}</div></td>
                                            <td class="text-end text-muted">Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</td>
                                            <td class="text-center fw-semibold">{{ $item->jumlah }}</td>
                                            <td class="text-end fw-bold text-slate-900">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-slate-50">
                                        <th colspan="3" class="text-end text-muted small text-uppercase">Total Tagihan</th>
                                        <th class="text-end text-primary fw-bold fs-5">Rp {{ number_format((float) $pesanan->total, 0, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </main>
@endsection
