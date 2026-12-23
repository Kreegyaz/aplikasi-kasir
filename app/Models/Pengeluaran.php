<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    use Dicatat;

    private const JENIS = 'Pengeluaran';

    protected $table = 'pengeluaran';

    protected $primaryKey = 'id_pengeluaran';

    protected $guarded = [];
}
