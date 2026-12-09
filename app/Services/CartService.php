<?php

namespace App\Services;

use App\Models\Buku;

class CartService
{
    private const SESSION_KEY = 'cart';

    /**
     * @return array<int|string, int>
     */
    public function raw(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }

    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    /**
     * Build the cart using fresh database prices and stock levels.
     *
     * @return array{items: array<int, array<string, mixed>>, total: float, count: int}
     */
    public function contents(): array
    {
        $cart = $this->raw();

        if ($cart === []) {
            return ['items' => [], 'total' => 0.0, 'count' => 0];
        }

        $buku = Buku::query()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0.0;

        foreach ($cart as $id => $jumlah) {
            $item = $buku->get((int) $id);

            if (! $item || $item->stok < 1) {
                unset($cart[$id]);

                continue;
            }

            $jumlah = (int) $jumlah;

            if ($jumlah > $item->stok) {
                $jumlah = $item->stok;
                $cart[$id] = $jumlah;
            }

            if ($jumlah < 1) {
                unset($cart[$id]);

                continue;
            }

            $subtotal = (float) $item->harga * $jumlah;

            $items[] = [
                'id' => $item->id,
                'judul' => $item->judul,
                'penulis' => $item->penulis,
                'harga' => (float) $item->harga,
                'stok' => $item->stok,
                'cover' => $item->cover,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        session()->put(self::SESSION_KEY, $cart);

        return [
            'items' => $items,
            'total' => $total,
            'count' => (int) array_sum($cart),
        ];
    }

    /**
     * @return array{type: string, message: string}
     */
    public function add(Buku $buku, int $jumlah = 1): array
    {
        $cart = $this->raw();
        $current = (int) ($cart[$buku->id] ?? 0);
        $baru = $current + max(1, $jumlah);

        if ($buku->stok < 1) {
            unset($cart[$buku->id]);
            session()->put(self::SESSION_KEY, $cart);

            return ['type' => 'danger', 'message' => 'Stok buku sedang habis.'];
        }

        if ($baru > $buku->stok) {
            $cart[$buku->id] = min($current, $buku->stok);
            if ($cart[$buku->id] < 1) {
                unset($cart[$buku->id]);
            }
            session()->put(self::SESSION_KEY, $cart);

            return [
                'type' => 'warning',
                'message' => 'Jumlah melebihi stok tersedia ('.$buku->stok.' unit).',
            ];
        }

        $cart[$buku->id] = $baru;
        session()->put(self::SESSION_KEY, $cart);

        return ['type' => 'success', 'message' => 'Buku ditambahkan ke keranjang.'];
    }

    /**
     * @return array{type: string, message: string}
     */
    public function update(Buku $buku, int $jumlah): array
    {
        $cart = $this->raw();

        if ($jumlah < 1) {
            unset($cart[$buku->id]);
            session()->put(self::SESSION_KEY, $cart);

            return ['type' => 'success', 'message' => 'Buku dihapus dari keranjang.'];
        }

        if ($buku->stok < 1) {
            unset($cart[$buku->id]);
            session()->put(self::SESSION_KEY, $cart);

            return ['type' => 'danger', 'message' => 'Stok buku sedang habis.'];
        }

        if ($jumlah > $buku->stok) {
            $cart[$buku->id] = $buku->stok;
            session()->put(self::SESSION_KEY, $cart);

            return [
                'type' => 'warning',
                'message' => 'Jumlah melebihi stok tersedia ('.$buku->stok.' unit).',
            ];
        }

        $cart[$buku->id] = $jumlah;
        session()->put(self::SESSION_KEY, $cart);

        return ['type' => 'success', 'message' => 'Jumlah buku berhasil diperbarui.'];
    }

    public function remove(Buku $buku): void
    {
        $cart = $this->raw();
        unset($cart[$buku->id]);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
