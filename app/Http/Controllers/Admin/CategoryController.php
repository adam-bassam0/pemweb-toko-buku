<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriRequest;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $kategori = Kategori::query()
            ->withCount('buku')
            ->orderBy('nama')
            ->get();

        $totalTanpaKategori = Buku::query()->whereNull('kategori_id')->count();

        return view('admin.categories.index', compact('kategori', 'totalTanpaKategori'));
    }

    public function store(KategoriRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Kategori::query()->create([
            'nama' => $validated['nama'],
            'slug' => $this->uniqueSlug($validated['nama']),
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori '".$validated['nama']."' berhasil ditambahkan.");
    }

    public function update(KategoriRequest $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validated();

        $kategori->update([
            'nama' => $validated['nama'],
            'slug' => $this->uniqueSlug($validated['nama'], $kategori->id),
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori '".$validated['nama']."' berhasil diperbarui.");
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        $nama = $kategori->nama;

        $kategori->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori '".$nama."' berhasil dihapus. Buku terkait kini berstatus tanpa kategori.");
    }

    /**
     * Build a clean, unique slug for a category name.
     */
    private function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama);

        if ($base === '') {
            $base = 'kategori-'.substr(bin2hex(random_bytes(4)), 0, 6);
        }

        $slug = $base;
        $counter = 1;

        while (
            Kategori::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.(++$counter);
        }

        return $slug;
    }
}
