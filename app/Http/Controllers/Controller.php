<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;

abstract class Controller
{
    /** Isi nota dalam satu baris, untuk catatan nota yang dibatalkan. */
    protected function ringkas(Collection $detail): string
    {
        return $detail->map(fn ($d) => $d->produk->nama_produk.' '.format_jumlah($d->jumlah).' '.$d->produk->satuan.' ('.format_rupiah($d->subtotal).')')->implode(', ');
    }

    protected function hapus(Model $model, string $nama): RedirectResponse
    {
        try {
            $model->delete();
        } catch (QueryException $e) {
            // SQLSTATE 23xxx: ditolak foreign key.
            if (! str_starts_with((string) $e->getCode(), '23')) {
                throw $e;
            }

            return back()->with('gagal', "$nama tidak bisa dihapus karena masih dipakai di data lain.");
        }

        return back()->with('sukses', "$nama berhasil dihapus.");
    }
}
