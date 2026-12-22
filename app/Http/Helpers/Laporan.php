<?php

namespace App\Http\Helpers;

use App\Models\DetailPenjualan;
use App\Models\Pembelian;
use App\Models\Pengeluaran;
use App\Models\Penjualan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Laporan
{
    /** Ringkasan keuangan per hari, termasuk hari tanpa transaksi. */
    public static function harian(Carbon $dari, Carbon $sampai): Collection
    {
        $waktu = [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()];
        $tanggal = [$dari->toDateString(), $sampai->toDateString()];

        $penjualan = Penjualan::whereBetween('created_at', $waktu)
            ->selectRaw('DATE(created_at) as tgl, SUM(bayar) as total')
            ->groupByRaw('DATE(created_at)')->pluck('total', 'tgl');
        $modal = DetailPenjualan::join('penjualan', 'penjualan.id_penjualan', '=', 'detail_penjualan.id_penjualan')
            ->whereBetween('penjualan.created_at', $waktu)
            ->selectRaw('DATE(penjualan.created_at) as tgl, SUM(detail_penjualan.harga_beli * detail_penjualan.jumlah) as total')
            ->groupByRaw('DATE(penjualan.created_at)')->pluck('total', 'tgl');
        $pembelian = Pembelian::whereBetween('tanggal', $tanggal)
            ->selectRaw('tanggal, SUM(bayar) as total')->groupBy('tanggal')->pluck('total', 'tanggal');
        $pengeluaran = Pengeluaran::whereBetween('tanggal', $tanggal)
            ->selectRaw('tanggal, SUM(nominal) as total')->groupBy('tanggal')->pluck('total', 'tanggal');

        return collect($dari->copy()->startOfDay()->toPeriod($sampai))->map(function ($hari) use ($penjualan, $modal, $pembelian, $pengeluaran) {
            $tgl = $hari->toDateString();
            $baris = [
                'tanggal' => $tgl,
                'penjualan' => (int) ($penjualan[$tgl] ?? 0),
                'modal' => (int) round($modal[$tgl] ?? 0),
                'pembelian' => (int) ($pembelian[$tgl] ?? 0),
                'pengeluaran' => (int) ($pengeluaran[$tgl] ?? 0),
            ];

            return $baris + ['laba' => $baris['penjualan'] - $baris['modal'] - $baris['pengeluaran']];
        });
    }
}
