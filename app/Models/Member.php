<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use Dicatat;

    private const JENIS = 'Pelanggan';

    protected $table = 'member';

    protected $primaryKey = 'id_member';

    protected $guarded = [];
}
