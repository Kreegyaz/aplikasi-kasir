<?php

namespace App\Http\Controllers;

use App\Http\Helpers\Laporan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ]);

        $dari = Carbon::parse($request->input('dari') ?? today()->startOfMonth());
        $sampai = Carbon::parse($request->input('sampai') ?? today()->max($dari));
        $harian = Laporan::harian($dari, $sampai);

        return view('laporan', [
            'dari' => $dari,
            'sampai' => $sampai,
            'total' => collect(['penjualan', 'modal', 'pembelian', 'pengeluaran', 'laba'])->mapWithKeys(fn ($k) => [$k => $harian->sum($k)]),
            'harian' => $harian->filter(fn ($h) => $h['penjualan'] || $h['modal'] || $h['pembelian'] || $h['pengeluaran']),
            'terlaris' => DetailPenjualan::with('produk')
                ->whereHas('penjualan', fn ($q) => $q->whereBetween('created_at', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()]))
                ->selectRaw('id_produk, SUM(jumlah) as jumlah, SUM(subtotal) as total')
                ->groupBy('id_produk')->orderByDesc('total')->limit(10)->get(),
        ]);
    }
}
