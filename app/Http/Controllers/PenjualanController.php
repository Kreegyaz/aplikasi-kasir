<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Riwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['tanggal' => ['nullable', 'date_format:Y-m-d']]);

        return view('penjualan.index', [
            'penjualan' => Penjualan::with('member', 'user')
                ->when($request->tanggal, fn ($query, $tanggal) => $query->whereDate('created_at', $tanggal))
                ->orderByDesc('id_penjualan')->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('penjualan.create', [
            // shortcut: semua produk dikirim sekaligus, ganti ke pencarian server kalau sudah ribuan produk.
            'produk' => Produk::orderBy('nama_produk')->get()->map(fn ($p) => [
                'id' => $p->id_produk,
                'nama' => $p->nama_produk,
                'merk' => $p->merk,
                'satuan' => $p->satuan,
                'harga' => $p->harga_jual,
                'diskon' => (int) $p->diskon,
                'stok' => $p->stok,
            ]),
            'member' => Member::orderBy('nama')->get(['id_member', 'nama', 'kode_member']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_member' => ['nullable', Rule::exists('member')],
            'diskon' => ['nullable', 'integer', 'between:0,100'],
            'diterima' => ['required', 'integer', 'min:0', 'max:2000000000'],
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.id_produk' => ['required', 'integer', 'distinct'],
            'items.*.jumlah' => ['required', 'decimal:0,2', 'min:0.01', 'max:1000000'],
        ]);

        $penjualan = DB::transaction(function () use ($data, $request) {
            $jumlah = collect($data['items'])->pluck('jumlah', 'id_produk');
            $produk = Produk::whereKey($jumlah->keys())->orderBy('id_produk')->lockForUpdate()->get();

            if ($produk->count() !== $jumlah->count()) {
                throw ValidationException::withMessages(['items' => 'Ada produk yang sudah dihapus. Muat ulang halaman kasir.']);
            }

            $detail = $produk->map(function (Produk $p) use ($jumlah) {
                $qty = (float) $jumlah[$p->id_produk];

                if ($p->stok < $qty) {
                    throw ValidationException::withMessages(['items' => "Stok {$p->nama_produk} tinggal ".format_jumlah($p->stok)." {$p->satuan}."]);
                }

                return [
                    'id_produk' => $p->id_produk,
                    'harga_beli' => $p->harga_beli,
                    'harga_jual' => $p->harga_jual,
                    'jumlah' => $qty,
                    'diskon' => (int) $p->diskon,
                    'subtotal' => (int) round($p->harga_jual * $qty * (100 - $p->diskon) / 100),
                ];
            });

            $total = $detail->sum('subtotal');
            $diskon = (int) ($data['diskon'] ?? 0);
            $bayar = (int) round($total * (100 - $diskon) / 100);

            if ($total > 2000000000) {
                throw ValidationException::withMessages(['items' => 'Total transaksi terlalu besar.']);
            }
            if ($data['diterima'] < $bayar) {
                throw ValidationException::withMessages(['diterima' => 'Uang diterima kurang dari '.format_rupiah($bayar).'.']);
            }

            $penjualan = Penjualan::create([
                'id_member' => $data['id_member'] ?? null,
                'id_user' => $request->user()->id,
                'total_item' => $detail->count(),
                'total_harga' => $total,
                'diskon' => $diskon,
                'bayar' => $bayar,
                'diterima' => $data['diterima'],
            ]);
            $penjualan->detail()->createMany($detail);
            $produk->each(fn (Produk $p) => Produk::whereKey($p->id_produk)->decrement('stok', (float) $jumlah[$p->id_produk]));

            return $penjualan;
        });

        return redirect()->route('penjualan.show', $penjualan)->with('sukses', 'Transaksi tersimpan. Kembalian '.format_rupiah($penjualan->diterima - $penjualan->bayar).'.');
    }

    public function show(Penjualan $penjualan)
    {
        return view('penjualan.show', ['penjualan' => $penjualan->load('detail.produk', 'member', 'user')]);
    }

    public function destroy(int $id)
    {
        DB::transaction(function () use ($id) {
            // Dikunci supaya klik ganda tidak mengembalikan stok dua kali.
            $penjualan = Penjualan::lockForUpdate()->findOrFail($id);

            foreach ($penjualan->detail()->orderBy('id_produk')->get() as $detail) {
                Produk::whereKey($detail->id_produk)->increment('stok', $detail->jumlah);
            }
            Riwayat::catat('batal', "Penjualan #$id", [
                'Waktu jual' => [tanggal_indonesia($penjualan->created_at, 'd M Y, H:i'), null],
                'Kasir' => [$penjualan->user->name, null],
                'Pembeli' => [$penjualan->member->nama ?? 'Umum', null],
                'Barang' => [$this->ringkas($penjualan->detail()->with('produk')->get()), null],
                'Total' => [format_rupiah($penjualan->bayar), null],
            ]);
            $penjualan->delete();
        });

        return redirect()->route('penjualan.index')->with('sukses', 'Transaksi dibatalkan dan stok dikembalikan.');
    }
}
