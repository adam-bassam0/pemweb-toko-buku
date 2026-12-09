<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $daftarPesanan = Pesanan::query()
            ->with(['detail', 'pembayaran'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->get();

        return view('orders.index', compact('daftarPesanan'));
    }
}
