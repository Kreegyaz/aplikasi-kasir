<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        return view('pengeluaran.index', [
            'pengeluaran' => Pengeluaran::where('deskripsi', 'like', '%'.$request->string('cari').'%')
                ->orderByDesc('tanggal')->orderByDesc('id_pengeluaran')->paginate(15)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        Pengeluaran::create($this->validasi($request));

        return back()->with('sukses', 'Pengeluaran berhasil ditambahkan.');
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $pengeluaran->update($this->validasi($request));

        return back()->with('sukses', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        return $this->hapus($pengeluaran, 'Pengeluaran');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'nominal' => ['required', 'integer', 'min:1', 'max:2000000000'],
        ]);
    }
}
