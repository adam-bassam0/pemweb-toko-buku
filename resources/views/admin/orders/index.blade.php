@extends('layouts.admin')

@section('title', 'Monitoring Pesanan — Admin BukuKu')

@section('content')
    @php
        $warnaPesanan = [
            'pending' => 'bg-warning-subtle text-warning border border-warning-subtle',
            'dibayar' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            'dikirim' => 'bg-primary-subtle text-primary border border-primary-subtle',
            'selesai' => 'bg-success-subtle text-success border border-success-subtle',
            'batal' => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        ];
    @endphp

    <main class="container my-4 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-receipt me-2 text-primary"></i>Monitoring Pesanan Masuk</h4>
                <p class="text-muted small mb-0">Pantau transaksi checkout, verifikasi bukti bayar, dan status pengiriman.</p>
            </div>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fs-6">
                Total: {{ $pesanan->count() }} Pesanan
            </span>
        </div>

        <div class="table-card shadow-sm mb-4">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="80" class="text-center">ID Order</th>
                            <th>Pelanggan</th>
                            <th class="text-end">Total Nilai</th>
                            <th class="text-center">Status Pesanan</th>
                            <th class="text-center">Metode</th>
                            <th class="text-center">Status Bayar</th>
                            <th class="text-center">Bukti Transfer</th>
                            <th>Waktu Pemesanan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesanan as $row)
                            @php($pembayaran = $row->pembayaran)
                            <tr>
                                <td class="text-center fw-bold text-slate-900">#{{ $row->id }}</td>
                                <td>
                                    <div class="fw-bold text-slate-900">{{ $row->user?->nama ?? 'Pengguna dihapus' }}</div>
                                    <div class="small text-muted"><i class="bi bi-envelope me-1"></i>{{ $row->user?->email }}</div>
                                </td>
                                <td class="text-end fw-bold text-slate-900 text-nowrap">Rp {{ number_format((float) $row->total, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $warnaPesanan[$row->status] ?? 'bg-secondary-subtle' }} py-1 px-2">{{ ucfirst($row->status) }}</span>
                                </td>
                                <td class="text-center">
                                    @if ($pembayaran?->metode === 'qris')
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-qr-code me-1"></i>QRIS</span>
                                    @elseif ($pembayaran?->metode === 'transfer')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-bank me-1"></i>Transfer</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($pembayaran?->status === 'lunas')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Lunas</span>
                                        @if ($pembayaran->dibayar_pada)
                                            <div class="small text-muted" style="font-size: 0.72rem;">{{ $pembayaran->dibayar_pada->format('d M H:i') }}</div>
                                        @endif
                                    @elseif ($pembayaran?->status === 'menunggu')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Menunggu</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif

                                    @if ($pembayaran?->kode_bayar)
                                        <div class="small text-muted" style="font-size: 0.72rem;"><code>{{ $pembayaran->kode_bayar }}</code></div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($pembayaran?->bukti)
                                        <a href="{{ route('payments.proof', $row) }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm p-1 px-2" title="Lihat Bukti Transfer">
                                            <i class="bi bi-image"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $row->created_at?->format('d M Y, H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-receipt display-5 d-block mb-2 text-secondary"></i>
                                    Belum ada pesanan masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
