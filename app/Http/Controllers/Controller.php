<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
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
