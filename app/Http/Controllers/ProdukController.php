<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        return view('produk.index', [
            'produk' => Produk::with('kategori')
                ->whereAny(['nama_produk', 'merk'], 'like', '%'.$request->string('cari').'%')
                ->when($request->boolean('menipis'), fn ($query) => $query->menipis())
                ->orderBy('nama_produk')->paginate(15)->withQueryString(),
            'kategori' => Kategori::orderBy('nama_kategori')->pluck('nama_kategori', 'id_kategori'),
        ]);
    }

    public function store(Request $request)
    {
        Produk::create(Arr::except($this->validasi($request), 'stok_awal'));

        return back()->with('sukses', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request);

        // Stok hanya ditimpa kalau memang diubah, supaya penjualan yang terjadi saat form terbuka tidak hilang.
        if ((float) $data['stok'] === (float) ($data['stok_awal'] ?? null)) {
            unset($data['stok']);
        }

        $produk->update(Arr::except($data, 'stok_awal'));

        return back()->with('sukses', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        return $this->hapus($produk, 'Produk');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_produk' => ['required', 'string', 'max:255', Rule::unique('produk')->ignore($request->route('produk'))],
            'id_kategori' => ['required', Rule::exists('kategori')],
            'merk' => ['nullable', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:20'],
            'harga_beli' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'harga_jual' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'diskon' => ['nullable', 'integer', 'between:0,100'],
            'stok' => ['required', 'decimal:0,2', 'min:0', 'max:1000000'],
            'stok_awal' => ['nullable', 'numeric'],
            'stok_minimum' => ['required', 'decimal:0,2', 'min:0', 'max:1000000'],
        ]);
    }
}
