<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Produk;
use App\Models\Riwayat;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PembelianController extends Controller
{
    public function index()
    {
        return view('pembelian.index', [
            'pembelian' => Pembelian::with('supplier')->orderByDesc('tanggal')->orderByDesc('id_pembelian')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('pembelian.create', [
            'supplier' => Supplier::orderBy('nama')->pluck('nama', 'id_supplier'),
            'produk' => Produk::orderBy('nama_produk')->get()->map(fn ($p) => [
                'id' => $p->id_produk,
                'nama' => $p->nama_produk,
                'merk' => $p->merk,
                'satuan' => $p->satuan,
                'harga' => $p->harga_beli,
                'diskon' => 0,
                'stok' => $p->stok,
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_supplier' => ['required', Rule::exists('supplier')],
            'tanggal' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'diskon' => ['nullable', 'integer', 'between:0,100'],
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.id_produk' => ['required', 'integer', 'distinct', Rule::exists('produk')],
            'items.*.jumlah' => ['required', 'decimal:0,2', 'min:0.01', 'max:1000000'],
            'items.*.harga' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ]);

        $pembelian = DB::transaction(function () use ($data) {
            $detail = collect($data['items'])->sortBy('id_produk')->map(fn ($item) => [
                'id_produk' => $item['id_produk'],
                'harga_beli' => (int) $item['harga'],
                'jumlah' => (float) $item['jumlah'],
                'subtotal' => (int) round($item['harga'] * $item['jumlah']),
            ]);
            $total = $detail->sum('subtotal');
            $diskon = (int) ($data['diskon'] ?? 0);

            if ($total > 2000000000) {
                throw ValidationException::withMessages(['items' => 'Total pembelian terlalu besar.']);
            }

            // Dikunci sebelum detail disimpan supaya transaksi bersamaan tidak deadlock.
            Produk::whereKey($detail->pluck('id_produk'))->orderBy('id_produk')->lockForUpdate()->get();

            $pembelian = Pembelian::create([
                'id_supplier' => $data['id_supplier'],
                'tanggal' => $data['tanggal'],
                'total_item' => $detail->count(),
                'total_harga' => $total,
                'diskon' => $diskon,
                'bayar' => (int) round($total * (100 - $diskon) / 100),
            ]);
            $pembelian->detail()->createMany($detail);

            foreach ($detail as $d) {
                // Harga beli produk mengikuti pembelian terakhir, setelah diskon nota.
                Produk::whereKey($d['id_produk'])->increment('stok', $d['jumlah'], [
                    'harga_beli' => (int) round($d['harga_beli'] * (100 - $diskon) / 100),
                ]);
            }

            return $pembelian;
        });

        return redirect()->route('pembelian.show', $pembelian)->with('sukses', 'Pembelian tersimpan dan stok bertambah.');
    }

    public function show(Pembelian $pembelian)
    {
        return view('pembelian.show', ['pembelian' => $pembelian->load('detail.produk', 'supplier')]);
    }

    public function destroy(int $id)
    {
        $kurang = DB::transaction(function () use ($id) {
            $pembelian = Pembelian::lockForUpdate()->findOrFail($id);
            $detail = $pembelian->detail()->get()->keyBy('id_produk');
            $produk = Produk::whereKey($detail->keys())->orderBy('id_produk')->lockForUpdate()->get();

            if ($kurang = $produk->first(fn ($p) => $p->stok < $detail[$p->id_produk]->jumlah)) {
                return $kurang;
            }

            $produk->each(fn ($p) => Produk::whereKey($p->id_produk)->decrement('stok', $detail[$p->id_produk]->jumlah));
            Riwayat::catat('batal', "Pembelian #$id", [
                'Tanggal beli' => [tanggal_indonesia($pembelian->tanggal), null],
                'Pemasok' => [$pembelian->supplier->nama, null],
                'Barang' => [$this->ringkas($pembelian->detail()->with('produk')->get()), null],
                'Total' => [format_rupiah($pembelian->bayar), null],
            ]);
            $pembelian->delete();
        });

        if ($kurang) {
            return back()->with('gagal', "Pembelian tidak bisa dibatalkan: sebagian {$kurang->nama_produk} sudah terjual.");
        }

        return redirect()->route('pembelian.index')->with('sukses', 'Pembelian dibatalkan dan stok dikurangi.');
    }
}
