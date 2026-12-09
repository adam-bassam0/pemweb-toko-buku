<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $pesanan = Pesanan::query()
            ->with(['user', 'pembayaran'])
            ->orderByDesc('id')
            ->get();

        return view('admin.orders.index', compact('pesanan'));
    }
}
