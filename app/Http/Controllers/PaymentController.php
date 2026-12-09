<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class PaymentController extends Controller
{
    public function show(Pesanan $pesanan): View
    {
        $this->authorize('view', $pesanan);

        $pesanan->load(['detail', 'pembayaran', 'user']);

        $pembayaran = $pesanan->pembayaran;

        $sudahLunas = in_array($pesanan->status, ['dibayar', 'dikirim', 'selesai'], true)
            || $pembayaran?->status === 'lunas';

        $totalBayar = (float) ($pembayaran?->jumlah ?? $pesanan->total);

        $qrData = 'BUKUKU|PESANAN:'.$pesanan->id
            .'|KODE:'.($pembayaran?->kode_bayar ?? '-')
            .'|TOTAL:'.(int) $totalBayar;

        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=260x260&margin=12&data='
            .rawurlencode($qrData);

        $rekening = [
            ['bank' => 'BCA', 'nomor' => '1234567890', 'nama' => 'BukuKu Store', 'color' => '#005bac'],
            ['bank' => 'Mandiri', 'nomor' => '9876543210', 'nama' => 'BukuKu Store', 'color' => '#003366'],
        ];

        return view('payments.show', compact(
            'pesanan',
            'pembayaran',
            'sudahLunas',
            'totalBayar',
            'qrUrl',
            'rekening',
        ));
    }

    public function confirm(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $this->authorize('confirm', $pesanan);

        $validated = $request->validate([
            'bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $pesanan->load('pembayaran');

        if (! $pesanan->pembayaran) {
            return redirect()
                ->route('orders.index')
                ->with('danger', 'Data pembayaran tidak ditemukan.');
        }

        if ($pesanan->pembayaran->status === 'lunas'
            || in_array($pesanan->status, ['dibayar', 'dikirim', 'selesai'], true)) {
            return redirect()
                ->route('payments.show', $pesanan)
                ->with('info', 'Pesanan ini sudah lunas.');
        }

        $buktiPath = null;

        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti', 'local');
        }

        try {
            DB::transaction(function () use ($pesanan, $buktiPath): void {
                $pembayaran = Pembayaran::query()
                    ->where('pesanan_id', $pesanan->id)
                    ->lockForUpdate()
                    ->first();

                if (! $pembayaran) {
                    throw new \RuntimeException('Data pembayaran tidak ditemukan.');
                }

                if ($pembayaran->status === 'lunas') {
                    throw new \RuntimeException('Pesanan ini sudah lunas.');
                }

                $pembayaran->update([
                    'status' => 'lunas',
                    'dibayar_pada' => now(),
                    'bukti' => $buktiPath ?? $pembayaran->bukti,
                ]);

                $pesanan->update(['status' => 'dibayar']);
            });
        } catch (Throwable $exception) {
            if ($buktiPath) {
                Storage::disk('local')->delete($buktiPath);
            }

            report($exception);

            return redirect()
                ->route('payments.show', $pesanan)
                ->with('danger', 'Konfirmasi pembayaran gagal: '.$exception->getMessage());
        }

        return redirect()
            ->route('payments.show', $pesanan)
            ->with('success', 'Terima kasih! Pembayaran pesanan #'.$pesanan->id.' berhasil dikonfirmasi.');
    }

    public function proof(Pesanan $pesanan): BinaryFileResponse
    {
        $this->authorize('viewProof', $pesanan);

        $pesanan->load('pembayaran');

        $bukti = $pesanan->pembayaran?->bukti;

        if (! $bukti) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        $disk = Storage::disk('local');
        $path = null;

        if (str_starts_with($bukti, 'bukti/')) {
            $path = $disk->path($bukti);
        } elseif (str_starts_with($bukti, 'storage/uploads/bukti/')) {
            // Compatibility with files uploaded by the native PHP version.
            $path = base_path('legacy/'.$bukti);
        }

        if (! $path || ! is_file($path)) {
            abort(404, 'File bukti tidak ditemukan.');
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (! in_array($mime, $allowed, true)) {
            abort(415, 'Format bukti tidak didukung.');
        }

        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Length' => (string) filesize($path),
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline; filename="'.basename($path).'"',
        ]);
    }
}
