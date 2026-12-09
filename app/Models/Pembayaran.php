<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'pesanan_id',
        'metode',
        'jumlah',
        'status',
        'kode_bayar',
        'bukti',
        'dibayar_pada',
    ];

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:0',
            'dibayar_pada' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Pesanan, $this>
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function sudahLunas(): bool
    {
        return $this->status === 'lunas';
    }
}
