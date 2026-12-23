@extends('layouts.master')

@section('title', 'Beranda')

@section('aksi')
    <a class="btn-primary" href="{{ route('penjualan.create') }}"><x-ikon nama="shopping-cart" /> Buka kasir</a>
@endsection

@section('content')
    @php($hariIni = $harian->last())
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-angka label="Penjualan hari ini" :nilai="format_rupiah($hariIni['penjualan'])">Kemarin {{ format_rupiah($harian[$harian->count() - 2]['penjualan']) }}</x-angka>
        <x-angka label="Penjualan bulan ini" :nilai="format_rupiah($bulan->sum('penjualan'))">{{ now()->translatedFormat('F Y') }}</x-angka>
        <x-angka label="Laba bersih bulan ini" :nilai="format_rupiah($bulan->sum('laba'))">Setelah pengeluaran {{ format_rupiah($bulan->sum('pengeluaran')) }}</x-angka>
        <x-angka label="Stok menipis" :nilai="$jumlahMenipis.' produk'"><a class="inline-flex min-h-12 items-center text-primary underline underline-offset-4" href="{{ route('produk.index', ['menipis' => 1]) }}">Lihat produk</a></x-angka>
    </div>

    <section class="card p-4" aria-labelledby="judul-grafik">
        <h2 class="font-semibold" id="judul-grafik">Penjualan 14 hari terakhir</h2>
        @php($maks = $harian->max('penjualan'))
        @if ($maks)
            <p class="mb-2 mt-3 border-b border-dashed pb-1 text-xs tabular-nums text-muted-foreground">Tertinggi {{ format_rupiah($maks) }}</p>
            <ol class="flex h-48 items-stretch">
                @foreach ($harian as $h)
                    <li class="group relative flex min-w-0 flex-1 flex-col justify-end outline-none" tabindex="0" aria-label="{{ tanggal_indonesia($h['tanggal']) }}: {{ format_rupiah($h['penjualan']) }}">
                        <div @class(['pointer-events-none absolute top-0 z-10 hidden whitespace-nowrap rounded-md border bg-background px-3 py-2 text-xs shadow-md group-hover:block group-focus:block', 'left-0' => $loop->index < 7, 'right-0' => $loop->index >= 7])>
                            <span class="block font-semibold tabular-nums">{{ format_rupiah($h['penjualan']) }}</span>
                            <span class="text-muted-foreground">{{ tanggal_indonesia($h['tanggal'], 'l, d M') }}</span>
                        </div>
                        <div class="flex flex-1 items-end justify-center border-b">
                            <div class="w-6 max-w-[70%] rounded-t bg-primary transition-opacity group-hover:opacity-80" style="height: {{ round($h['penjualan'] / $maks * 100, 2) }}%"></div>
                        </div>
                        <span @class(['self-center pt-1.5 text-xs tabular-nums text-muted-foreground', 'max-sm:invisible' => $loop->index % 3 !== 1])>{{ tanggal_indonesia($h['tanggal'], 'd/m') }}</span>
                    </li>
                @endforeach
            </ol>
        @else
            <p class="py-12 text-center text-muted-foreground">Belum ada penjualan dalam 14 hari terakhir.</p>
        @endif
    </section>

    <div class="grid items-start gap-4 lg:grid-cols-2">
        <section class="card overflow-x-auto">
            <h2 class="p-4 pb-2 font-semibold">Stok menipis</h2>
            <table class="table">
                <tbody>
                    @forelse ($menipis as $p)
                        <tr>
                            <td class="font-medium">{{ $p->nama_produk }}</td>
                            <td class="angka">{{ format_jumlah($p->stok) }} {{ $p->satuan }}<span class="block text-xs text-muted-foreground">batas {{ format_jumlah($p->stok_minimum) }}</span></td>
                        </tr>
                    @empty
                        <x-kosong kolom="2">Semua stok aman.</x-kosong>
                    @endforelse
                </tbody>
            </table>
        </section>
        <section class="card overflow-x-auto">
            <h2 class="p-4 pb-2 font-semibold">Transaksi terbaru</h2>
            <table class="table">
                <tbody>
                    @forelse ($terbaru as $t)
                        <tr>
                            <td><a class="inline-flex min-h-12 items-center pr-2 font-medium text-primary underline underline-offset-4" href="{{ route('penjualan.show', $t) }}">#{{ $t->id_penjualan }}</a> {{ $t->member->nama ?? 'Umum' }}</td>
                            <td class="angka font-medium">{{ format_rupiah($t->bayar) }}<span class="block text-xs font-normal text-muted-foreground">{{ tanggal_indonesia($t->created_at, 'd M, H:i') }}</span></td>
                        </tr>
                    @empty
                        <x-kosong kolom="2">Belum ada transaksi.</x-kosong>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
@endsection
