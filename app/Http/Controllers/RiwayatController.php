<?php

namespace App\Http\Controllers;

use App\Models\Riwayat;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate(['tanggal' => ['nullable', 'date_format:Y-m-d']]);

        return view('riwayat', [
            'riwayat' => Riwayat::query()
                ->when($request->tanggal, fn ($query, $tanggal) => $query->whereDate('created_at', $tanggal))
                ->whereAny(['objek', 'nama_user'], 'like', '%'.$request->string('cari').'%')
                ->orderByDesc('id')->paginate(25)->withQueryString(),
        ]);
    }
}
