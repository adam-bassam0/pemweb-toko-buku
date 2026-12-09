<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $kataCari = trim((string) $request->query('cari', ''));
        $kategoriParam = trim((string) $request->query('kategori', ''));
        $urutkan = (string) $request->query('urutkan', 'terbaru');

        $daftarKategori = Kategori::query()
            ->withCount('buku')
            ->orderBy('nama')
            ->get();

        $totalSemuaBuku = Buku::query()->count();

        $kategoriAktif = null;

        if ($kategoriParam !== '') {
            $kategoriAktif = $daftarKategori->first(
                fn (Kategori $kategori): bool => $kategori->slug === $kategoriParam
                    || (string) $kategori->id === $kategoriParam
            );
        }

        $buku = Buku::query()
            ->with('kategori')
            ->when($kataCari !== '', function ($query) use ($kataCari): void {
                $query->where(function ($query) use ($kataCari): void {
                    $query->where('judul', 'like', '%'.$kataCari.'%')
                        ->orWhere('penulis', 'like', '%'.$kataCari.'%');
                });
            })
            ->when($kategoriAktif, fn ($query) => $query->where('kategori_id', $kategoriAktif->id))
            ->orderBy(...$this->orderBy($urutkan))
            ->get();

        return view('catalog.index', compact(
            'buku',
            'daftarKategori',
            'totalSemuaBuku',
            'kategoriAktif',
            'kataCari',
            'urutkan',
        ));
    }

    public function show(Buku $buku): View
    {
        $buku->load('kategori');

        return view('catalog.show', compact('buku'));
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function orderBy(string $urutkan): array
    {
        return match ($urutkan) {
            'termurah' => ['harga', 'asc'],
            'termahal' => ['harga', 'desc'],
            'abjad' => ['judul', 'asc'],
            default => ['id', 'desc'],
        };
    }
}
