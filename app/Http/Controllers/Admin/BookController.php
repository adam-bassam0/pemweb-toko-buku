<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BukuRequest;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $searchJudul = trim((string) $request->query('cari', ''));
        $kategoriFilter = (int) $request->query('kategori', 0);

        $buku = Buku::query()
            ->with('kategori')
            ->when($searchJudul !== '', function ($query) use ($searchJudul): void {
                $query->where(function ($query) use ($searchJudul): void {
                    $query->where('judul', 'like', '%'.$searchJudul.'%')
                        ->orWhere('penulis', 'like', '%'.$searchJudul.'%');
                });
            })
            ->when($kategoriFilter > 0, fn ($query) => $query->where('kategori_id', $kategoriFilter))
            ->orderByDesc('id')
            ->get();

        $kategoriList = Kategori::query()->orderBy('nama')->get(['id', 'nama']);

        $totalBukuCount = Buku::query()->count();
        $totalStokSum = (int) Buku::query()->sum('stok');
        $totalKategoriCount = Kategori::query()->count();
        $totalStokRendah = Buku::query()->where('stok', '<=', 5)->count();

        return view('admin.books.index', compact(
            'buku',
            'kategoriList',
            'searchJudul',
            'kategoriFilter',
            'totalBukuCount',
            'totalStokSum',
            'totalKategoriCount',
            'totalStokRendah',
        ));
    }

    public function create(): View
    {
        $kategoriList = Kategori::query()->orderBy('nama')->get(['id', 'nama']);

        return view('admin.books.create', compact('kategoriList'));
    }

    public function store(BukuRequest $request): RedirectResponse
    {
        Buku::query()->create($request->validated());

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku baru berhasil ditambahkan!');
    }

    public function edit(Buku $buku): View
    {
        $kategoriList = Kategori::query()->orderBy('nama')->get(['id', 'nama']);

        return view('admin.books.edit', compact('buku', 'kategoriList'));
    }

    public function update(BukuRequest $request, Buku $buku): RedirectResponse
    {
        $buku->update($request->validated());

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        try {
            $buku->delete();
        } catch (Throwable) {
            return redirect()
                ->route('admin.books.index')
                ->with('danger', 'Gagal menghapus buku. Pastikan tidak ada pesanan terkait.');
        }

        return redirect()
            ->route('admin.books.index')
            ->with('warning', 'Buku berhasil dihapus dari sistem.');
    }
}
