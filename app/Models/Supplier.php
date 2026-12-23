<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use Dicatat;

    private const JENIS = 'Pemasok';

    protected $table = 'supplier';

    protected $primaryKey = 'id_supplier';

    protected $guarded = [];
}
