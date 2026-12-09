@extends('layouts.app')

@section('title', 'Pembayaran Pesanan #'.$pesanan->id.' — BukuKu')

@section('content')
    <main class="container my-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-credit-card-2-front me-2 text-primary"></i>Pembayaran Pesanan #{{ $pesanan->id }}</h2>
                <p class="text-muted mb-0">Dibuat pada {{ $pesanan->created_at?->format('d M Y, H:i') }}</p>
            </div>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-receipt me-1"></i>Lihat Semua Pesanan
            </a>
        </div>

        @if ($sudahLunas)
            <div class="card border-0 shadow-sm rounded-4 text-center py-5 my-4 bg-white">
                <div class="card-body">
                    <div class="d-inline-flex p-4 rounded-circle bg-success bg-opacity-10 text-success mb-3">
                        <i class="bi bi-check-circle-fill display-3"></i>
                    </div>
                    <h3 class="fw-bold text-slate-900 mb-2">Pembayaran Berhasil!</h3>
                    <p class="text-muted mb-3 mx-auto" style="max-width: 480px;">
                        Terima kasih, pesanan Anda telah lunas dan sedang disiapkan untuk pengiriman.
                    </p>
                    <div class="p-3 bg-slate-50 border rounded-3 d-inline-block text-start mb-4">
                        <div class="small text-muted">Metode: <strong>{{ $pembayaran?->metode === 'qris' ? 'QRIS' : 'Transfer Bank' }}</strong></div>
                        <div class="small text-muted">Kode Pembayaran: <code>{{ $pembayaran?->kode_bayar ?? '-' }}</code></div>
                        @if ($pembayaran?->dibayar_pada)
                            <div class="small text-muted">Waktu Bayar: {{ $pembayaran->dibayar_pada->format('d M Y, H:i') }}</div>
                        @endif
                    </div>
                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                        <a href="{{ route('orders.index') }}" class="btn btn-primary px-4 py-2 fw-bold">
                            <i class="bi bi-receipt me-1"></i>Ke Riwayat Pesanan
                        </a>
                        @if ($pembayaran?->bukti)
                            <a href="{{ route('payments.proof', $pesanan) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary px-4 py-2">
                                <i class="bi bi-image me-1"></i>Lihat Bukti Bayar
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @elseif (! $pembayaran)
            <div class="alert alert-warning border-0 shadow-sm rounded-3">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Data pembayaran untuk pesanan ini tidak ditemukan. Silakan hubungi admin toko.
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <div class="p-4 bg-slate-50 border-bottom border-slate-200 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0 text-slate-900">
                                @if ($pembayaran->metode === 'qris')
                                    <i class="bi bi-qr-code text-primary me-2"></i>Instruksi Bayar QRIS
                                @else
                                    <i class="bi bi-bank text-success me-2"></i>Instruksi Transfer Bank
                                @endif
                            </h5>
                            <span class="badge bg-warning-subtle text-warning">Menunggu Bayar</span>
                        </div>

                        <div class="card-body p-4 p-md-5">
                            <div class="text-center mb-4 pb-3 border-bottom border-slate-200">
                                <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em;">Total Tagihan</div>
                                <div class="display-6 fw-bold text-primary my-1">Rp {{ number_format($totalBayar, 0, ',', '.') }}</div>
                                <div class="small text-muted">Kode Bayar: <code class="fw-bold fs-6">{{ $pembayaran->kode_bayar }}</code></div>
                            </div>

                            @if ($pembayaran->metode === 'qris')
                                <div class="text-center mb-4">
                                    <div class="d-inline-block p-3 bg-white rounded-4 border shadow-sm mb-3">
                                        <img
                                            src="{{ $qrUrl }}"
                                            alt="Kode QRIS"
                                            class="img-fluid"
                                            style="max-width: 240px;"
                                            onerror="this.style.display='none';document.getElementById('qr-fallback').style.display='block';"
                                        >
                                    </div>
                                    <div id="qr-fallback" class="alert alert-warning" style="display: none;">
                                        Kode QR tidak dapat dimuat otomatis. Sebutkan kode bayar <strong>{{ $pembayaran->kode_bayar }}</strong> ke admin.
                                    </div>
                                    <p class="small text-muted mx-auto" style="max-width: 380px;">
                                        Scan kode QR di atas menggunakan aplikasi e-wallet atau mobile banking favorit Anda (BCA, GoPay, OVO, Dana, dll.).
                                    </p>
                                </div>
                            @else
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-slate-900 mb-2">Rekening Tujuan Transfer:</label>
                                    <div class="row g-3">
                                        @foreach ($rekening as $r)
                                            <div class="col-sm-6">
                                                <div class="p-3 bg-slate-50 border rounded-3 h-100">
                                                    <span class="badge bg-dark mb-2">{{ $r['bank'] }}</span>
                                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                                        <code class="fs-6 fw-bold text-slate-900">{{ $r['nomor'] }}</code>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="copyText('{{ $r['nomor'] }}', this)" title="Salin nomor">
                                                            <i class="bi bi-copy"></i>
                                                        </button>
                                                    </div>
                                                    <div class="small text-muted">a.n. {{ $r['nama'] }}</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="alert alert-info border-0 shadow-xs rounded-3 small mt-3 mb-0">
                                        <i class="bi bi-info-circle-fill me-1"></i>
                                        Pastikan transfer <strong>tepat sebesar Rp {{ number_format($totalBayar, 0, ',', '.') }}</strong> dan sertakan kode <strong>{{ $pembayaran->kode_bayar }}</strong> pada berita transfer.
                                    </div>
                                </div>
                            @endif

                            <div class="p-4 bg-slate-50 rounded-4 border border-slate-200">
                                <h6 class="fw-bold text-slate-900 mb-1">Konfirmasi Pembayaran</h6>
                                <p class="small text-muted mb-3">Setelah menyelesaikan pembayaran, silakan tekan tombol di bawah ini.</p>

                                <form action="{{ route('payments.confirm', $pesanan) }}" method="POST" enctype="multipart/form-data" onsubmit="return confirm('Konfirmasi bahwa pembayaran sudah dilakukan?');">
                                    @csrf

                                    @if ($pembayaran->metode === 'transfer')
                                        <div class="mb-3">
                                            <label for="bukti" class="form-label small fw-semibold">Unggah Bukti Transfer (Opsional)</label>
                                            <input type="file" name="bukti" id="bukti" class="form-control" accept="image/jpeg,image/png,image/webp">
                                            <div class="form-text small">Maksimal 2 MB (format JPG, PNG, atau WebP).</div>
                                            @error('bukti')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    @endif

                                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold d-flex align-items-center justify-content-center gap-2">
                                        <i class="bi bi-check2-circle fs-5"></i>Saya Sudah Membayar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                        <h5 class="fw-bold text-slate-900 mb-3">Rincian Buku</h5>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-3">
                                <thead>
                                    <tr>
                                        <th>Buku</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pesanan->detail as $d)
                                        <tr>
                                            <td class="small fw-semibold">{{ $d->judul }}</td>
                                            <td class="text-center small">{{ $d->jumlah }}</td>
                                            <td class="text-end small text-nowrap">Rp {{ number_format((float) $d->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2" class="text-end pt-3">Total Tagihan</th>
                                        <th class="text-end text-primary pt-3 fw-bold">Rp {{ number_format((float) $pesanan->total, 0, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="p-3 bg-slate-50 rounded-3 border border-slate-200 small text-muted">
                            <div class="mb-1"><i class="bi bi-person me-1"></i>Pemesan: <strong>{{ $pesanan->user->nama }}</strong></div>
                            <div><i class="bi bi-envelope me-1"></i>{{ $pesanan->user->email }}</div>
                        </div>

                        <div class="alert alert-secondary small mt-3 mb-0 border-0">
                            <i class="bi bi-info-circle me-1"></i>
                            Ini adalah sistem simulasi pembayaran untuk keperluan pembelajaran.
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </main>
@endsection

@push('scripts')
    <script>
        function copyText(text, btn) {
            navigator.clipboard.writeText(text).then(() => {
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check text-success"></i>';
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                }, 2000);
            });
        }
    </script>
@endpush
