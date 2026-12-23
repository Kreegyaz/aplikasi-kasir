<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        return view('kategori.index', [
            'kategori' => Kategori::where('nama_kategori', 'like', '%'.$request->string('cari').'%')
                ->withCount('produk')->orderBy('nama_kategori')->paginate(15)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        Kategori::create($this->validasi($request));

        return back()->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->validasi($request));

        return back()->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        return $this->hapus($kategori, 'Kategori');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', Rule::unique('kategori')->ignore($request->route('kategori'))],
        ]);
    }
}
