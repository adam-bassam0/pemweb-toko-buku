<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $table = 'buku';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kategori_id',
        'judul',
        'penulis',
        'penerbit',
        'harga',
        'stok',
        'deskripsi',
        'cover',
    ];

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:0',
            'stok' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Kategori, $this>
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * @return HasMany<DetailPesanan, $this>
     */
    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'buku_id');
    }

    public function isTersedia(): bool
    {
        return $this->stok > 0;
    }
}
