<?php

namespace App\Http\Controllers;

use App\Http\Helpers\Laporan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->user()->cannot('admin')) {
            return redirect()->route('penjualan.create');
        }

        return view('dashboard', [
            'harian' => Laporan::harian(today()->subDays(13), today()),
            'bulan' => Laporan::harian(today()->startOfMonth(), today()),
            'menipis' => Produk::menipis()->orderBy('stok')->limit(6)->get(),
            'jumlahMenipis' => Produk::menipis()->count(),
            'terbaru' => Penjualan::with('member')->latest('id_penjualan')->limit(6)->get(),
        ]);
    }
}
