<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Catatan siapa mengubah apa. Hanya ditambah, tidak pernah diubah atau dihapus oleh aplikasi. */
class Riwayat extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'riwayat';

    protected $guarded = [];

    protected $casts = ['perubahan' => 'array'];

    /** @param array<string, array{?string, ?string}> $perubahan label => [nilai lama, nilai baru] */
    public static function catat(string $aksi, string $objek, array $perubahan): void
    {
        static::create([
            'nama_user' => auth()->user()?->getOriginal('name') ?? 'Sistem',
            'aksi' => $aksi,
            'objek' => Str::limit($objek, 250),
            'perubahan' => $perubahan,
        ]);
    }
}
