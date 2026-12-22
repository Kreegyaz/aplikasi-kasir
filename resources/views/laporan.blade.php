@extends('layouts.master')

@section('title', 'Laporan Keuangan')

@section('aksi')
    <button class="btn-outline" type="button" onclick="print()"><x-ikon nama="printer" /> Cetak</button>
@endsection

@section('content')
    <form class="flex flex-wrap items-end gap-2 print:hidden">
        <div class="space-y-1.5">
            <label class="label" for="dari">Dari</label>
            <input class="input" id="dari" name="dari" type="date" value="{{ $dari->toDateString() }}">
        </div>
        <div class="space-y-1.5">
            <label class="label" for="sampai">Sampai</label>
            <input class="input" id="sampai" name="sampai" type="date" value="{{ $sampai->toDateString() }}">
        </div>
        <button class="btn-primary">Tampilkan</button>
    </form>
    @if ($errors->any())
        <p class="text-destructive" role="alert">{{ $errors->first() }}</p>
    @endif
    <h2 class="hidden text-lg font-semibold print:block">Laporan {{ $toko->nama_perusahaan }}, {{ tanggal_indonesia($dari) }} – {{ tanggal_indonesia($sampai) }}</h2>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-angka label="Penjualan" :nilai="format_rupiah($total['penjualan'])">Uang masuk dari transaksi</x-angka>
        <x-angka label="Modal barang terjual" :nilai="format_rupiah($total['modal'])">Belanja stok periode ini {{ format_rupiah($total['pembelian']) }}</x-angka>
        <x-angka label="Pengeluaran" :nilai="format_rupiah($total['pengeluaran'])">Biaya operasional toko</x-angka>
        <x-angka label="Laba bersih" :nilai="format_rupiah($total['laba'])">Penjualan − modal − pengeluaran</x-angka>
    </div>

    <section class="card overflow-x-auto">
        <h2 class="p-4 pb-2 font-semibold">Rincian harian</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th class="angka">Penjualan</th>
                    <th class="angka">Modal terjual</th>
                    <th class="angka">Pengeluaran</th>
                    <th class="angka">Laba bersih</th>
                    <th class="angka">Belanja stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($harian as $h)
                    <tr>
                        <td class="whitespace-nowrap">{{ tanggal_indonesia($h['tanggal']) }}</td>
                        <td class="angka">{{ format_rupiah($h['penjualan']) }}</td>
                        <td class="angka">{{ format_rupiah($h['modal']) }}</td>
                        <td class="angka">{{ format_rupiah($h['pengeluaran']) }}</td>
                        <td @class(['angka font-medium', 'text-destructive' => $h['laba'] < 0])>{{ format_rupiah($h['laba']) }}</td>
                        <td class="angka">{{ format_rupiah($h['pembelian']) }}</td>
                    </tr>
                @empty
                    <x-kosong kolom="6">Tidak ada transaksi pada periode ini.</x-kosong>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="card overflow-x-auto">
        <h2 class="p-4 pb-2 font-semibold">Produk terlaris</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="angka">Terjual</th>
                    <th class="angka">Nilai penjualan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($terlaris as $t)
                    <tr>
                        <td class="font-medium">{{ $t->produk->nama_produk }}</td>
                        <td class="angka">{{ format_jumlah($t->jumlah) }} {{ $t->produk->satuan }}</td>
                        <td class="angka">{{ format_rupiah($t->total) }}</td>
                    </tr>
                @empty
                    <x-kosong kolom="3" />
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
