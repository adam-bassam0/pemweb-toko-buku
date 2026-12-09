<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View
    {
        $cart = $this->cart->contents();

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Buku $buku): RedirectResponse
    {
        $result = $this->cart->add($buku, max(1, (int) $request->input('jumlah', 1)));

        session()->flash('cart_message', [
            'type' => $result['type'],
            'text' => $result['message'],
        ]);

        if ($result['type'] === 'success') {
            $cartCount = $this->cart->count();

            session()->flash('cart_toast', [
                'title' => 'Berhasil Ditambahkan',
                'text' => 'Buku "'.$buku->judul.'" berhasil dimasukkan ke keranjang belanja!',
                'total' => $cartCount,
            ]);
        }

        return $this->redirectBack($request);
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:0'],
        ]);

        $result = $this->cart->update($buku, (int) $validated['jumlah']);

        session()->flash('cart_message', [
            'type' => $result['type'],
            'text' => $result['message'],
        ]);

        return redirect()->route('cart.index');
    }

    public function remove(Buku $buku): RedirectResponse
    {
        $this->cart->remove($buku);

        return redirect()
            ->route('cart.index')
            ->with('cart_message', ['type' => 'success', 'text' => 'Buku berhasil dihapus dari keranjang.']);
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return redirect()
            ->route('cart.index')
            ->with('cart_message', ['type' => 'success', 'text' => 'Keranjang berhasil dikosongkan.']);
    }

    /**
     * Return to the page that submitted the form, but only for internal paths.
     */
    private function redirectBack(Request $request): RedirectResponse
    {
        $returnUrl = trim((string) $request->input('return_url', ''));

        $isInternal = $returnUrl !== ''
            && Str::startsWith($returnUrl, '/')
            && ! Str::startsWith($returnUrl, '//')
            && ! str_contains($returnUrl, '\\');

        return $isInternal
            ? redirect()->to($returnUrl)
            : redirect()->route('cart.index');
    }
}
