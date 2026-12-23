<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use Dicatat;

    private const JENIS = 'Kategori';

    protected $table = 'kategori';

    protected $primaryKey = 'id_kategori';

    protected $guarded = [];

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_kategori');
    }
}
