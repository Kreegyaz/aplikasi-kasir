<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produk extends Model
{
    use Dicatat;

    private const JENIS = 'Produk';

    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    protected $guarded = [];

    protected $casts = ['stok' => 'float', 'stok_minimum' => 'float'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function scopeMenipis(Builder $query): void
    {
        $query->whereColumn('stok', '<=', 'stok_minimum');
    }
}
