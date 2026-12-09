<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class SetupController extends Controller
{
    public function index(): View
    {
        if (! app()->environment('local') && ! auth()->user()?->isAdmin()) {
            abort(404);
        }

        $serverOnline = false;
        $databaseOnline = false;
        $error = null;

        try {
            DB::connection()->getPdo();
            $serverOnline = true;
            $databaseOnline = true;
        } catch (Throwable $exception) {
            $error = $exception->getMessage();
        }

        $tabelStatus = [];

        if ($databaseOnline) {
            foreach (['kategori', 'buku', 'users', 'pesanan', 'detail_pesanan', 'pembayaran'] as $table) {
                $exists = Schema::hasTable($table);
                $tabelStatus[$table] = [
                    'ada' => $exists,
                    'total' => $exists ? (int) DB::table($table)->count() : 0,
                ];
            }
        }

        $infoTabel = [
            'kategori' => 'Klasifikasi & kategori tema buku',
            'buku' => 'Data inventaris katalog buku (judul, harga, stok, cover)',
            'users' => 'Akun pelanggan & administrator toko',
            'pesanan' => 'Header transaksi checkout pelanggan',
            'detail_pesanan' => 'Rincian item buku dalam setiap pesanan',
            'pembayaran' => 'Status pembayaran & kode bayar (QRIS / Transfer Bank)',
        ];

        return view('setup.index', compact(
            'serverOnline',
            'databaseOnline',
            'error',
            'tabelStatus',
            'infoTabel',
        ));
    }

    public function reset(): RedirectResponse
    {
        if (! app()->environment('local')) {
            abort(404);
        }

        try {
            Artisan::call('migrate:fresh', [
                '--seed' => true,
                '--force' => true,
            ]);

            return redirect()
                ->route('setup')
                ->with('success', 'Database berhasil dibuat baru dan diisi katalog, kategori, serta akun demo.');
        } catch (Throwable $exception) {
            return redirect()
                ->route('setup')
                ->with('danger', 'Gagal menginisialisasi database: '.$exception->getMessage());
        }
    }
}
