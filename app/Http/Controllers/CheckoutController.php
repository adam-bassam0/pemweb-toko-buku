<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View|RedirectResponse
    {
        $cart = $this->cart->contents();

        if ($cart['items'] === []) {
            return redirect()
                ->route('cart.index')
                ->with('cart_message', ['type' => 'warning', 'text' => 'Keranjang masih kosong.']);
        }

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'metode' => ['required', 'in:qris,transfer'],
        ]);

        $rawCart = $this->cart->raw();

        if ($rawCart === []) {
            return redirect()
                ->route('cart.index')
                ->with('cart_message', ['type' => 'warning', 'text' => 'Keranjang masih kosong.']);
        }

        try {
            $pesanan = DB::transaction(function () use ($rawCart, $validated, $request): Pesanan {
                $items = [];
                $total = 0.0;

                foreach ($rawCart as $id => $jumlah) {
                    $id = (int) $id;
                    $jumlah = (int) $jumlah;

                    if ($id <= 0 || $jumlah <= 0) {
                        continue;
                    }

                    $buku = Buku::query()->whereKey($id)->lockForUpdate()->first();

                    if (! $buku) {
                        throw new \RuntimeException('Ada buku di keranjang yang sudah tidak tersedia.');
                    }

                    if ($buku->stok < $jumlah) {
                        throw new \RuntimeException(
                            'Stok "'.$buku->judul.'" tidak mencukupi (tersisa '.$buku->stok.').'
                        );
                    }

                    $harga = (float) $buku->harga;
                    $subtotal = $harga * $jumlah;

                    $items[] = [
                        'buku_id' => $buku->id,
                        'judul' => $buku->judul,
                        'harga' => $harga,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotal,
                    ];

                    $total += $subtotal;
                }

                if ($items === []) {
                    throw new \RuntimeException('Tidak ada item valid untuk dipesan.');
                }

                $pesanan = Pesanan::query()->create([
                    'user_id' => $request->user()->id,
                    'total' => $total,
                    'status' => 'pending',
                ]);

                $kodeBayar = $this->uniquePaymentCode();

                Pembayaran::query()->create([
                    'pesanan_id' => $pesanan->id,
                    'metode' => $validated['metode'],
                    'jumlah' => $total,
                    'status' => 'menunggu',
                    'kode_bayar' => $kodeBayar,
                ]);

                foreach ($items as $item) {
                    $pesanan->detail()->create($item);

                    $updated = Buku::query()
                        ->whereKey($item['buku_id'])
                        ->where('stok', '>=', $item['jumlah'])
                        ->decrement('stok', $item['jumlah']);

                    if ($updated !== 1) {
                        throw new \RuntimeException('Stok berubah saat checkout. Silakan coba lagi.');
                    }
                }

                return $pesanan;
            });
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('cart.index')
                ->with('cart_message', [
                    'type' => 'danger',
                    'text' => 'Checkout dibatalkan: '.$exception->getMessage(),
                ]);
        }

        $this->cart->clear();
        session()->regenerateToken();

        return redirect()
            ->route('payments.show', $pesanan)
            ->with('success', 'Pesanan #'.$pesanan->id.' berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    private function uniquePaymentCode(): string
    {
        do {
            $code = 'BK-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
        } while (Pembayaran::query()->where('kode_bayar', $code)->exists());

        return $code;
    }
}
