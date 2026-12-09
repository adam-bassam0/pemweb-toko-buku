<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
    ];

    public $timestamps = false;

    /**
     * @return HasMany<Buku, $this>
     */
    public function buku(): HasMany
    {
        return $this->hasMany(Buku::class, 'kategori_id');
    }

    /**
     * Bootstrap icon used by the catalog category pills.
     */
    public function icon(): string
    {
        return match ($this->slug) {
            'fiksi-sastra' => 'bi-magic',
            'pengembangan-diri' => 'bi-graph-up-arrow',
            'komik-manga' => 'bi-emoji-smile',
            'pelajaran-sains' => 'bi-mortarboard',
            'agama-filsafat' => 'bi-brightness-high',
            'anak-anak' => 'bi-balloon',
            default => 'bi-tag-fill',
        };
    }
}
