@extends('layouts.master')

@section('title', 'Nota #'.$penjualan->id_penjualan)

@section('aksi')
    @can('admin')
        <form method="post" action="{{ route('penjualan.destroy', $penjualan) }}" data-konfirmasi="Transaksi #{{ $penjualan->id_penjualan }} akan dihapus dan stok barangnya dikembalikan.">
            @csrf
            @method('delete')
            <button class="btn-outline mr-4 text-destructive">Batalkan</button>
        </form>
    @endcan
    <button class="btn-outline" type="button" onclick="print()"><x-ikon nama="printer" /> Cetak</button>
    <a class="btn-primary" href="{{ route('penjualan.create') }}"><x-ikon nama="plus" /><span class="max-sm:sr-only">Transaksi baru</span></a>
@endsection

@section('content')
    {{-- Lebar cetak 72mm: area cetak printer struk 80mm. --}}
    <article class="card mx-auto max-w-md p-6 print:mx-0 print:w-[72mm] print:border-0 print:p-2 print:text-[12px] print:leading-4 print:shadow-none">
        <header class="border-b border-dashed pb-4 text-center">
            <h2 class="text-base font-semibold print:text-[16px] print:leading-6">{{ $toko->nama_perusahaan }}</h2>
            <p class="text-muted-foreground print:text-foreground">{{ $toko->alamat }}</p>
            <p class="text-muted-foreground print:text-foreground">{{ $toko->telepon }}</p>
        </header>
        <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 border-b border-dashed py-3 [&>dd]:text-right">
            <dt>Nota</dt><dd>#{{ $penjualan->id_penjualan }}</dd>
            <dt>Waktu</dt><dd>{{ tanggal_indonesia($penjualan->created_at, 'd M Y, H:i') }}</dd>
            <dt>Kasir</dt><dd>{{ $penjualan->user->name }}</dd>
            <dt>Pembeli</dt><dd>{{ $penjualan->member->nama ?? 'Umum' }}</dd>
        </dl>
        <ul class="space-y-2 border-b border-dashed py-3">
            @foreach ($penjualan->detail as $d)
                <li>
                    <span class="font-medium">{{ $d->produk->nama_produk }}</span>
                    <span class="flex justify-between tabular-nums">
                        <span>{{ format_jumlah($d->jumlah) }} {{ $d->produk->satuan }} × {{ format_angka($d->harga_jual) }}{{ $d->diskon ? " (-{$d->diskon}%)" : '' }}</span>
                        <span>{{ format_angka($d->subtotal) }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
        <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 pt-3 tabular-nums [&>dd]:text-right">
            @if ($penjualan->diskon)
                <dt>Subtotal</dt><dd>{{ format_rupiah($penjualan->total_harga) }}</dd>
                <dt>Diskon {{ $penjualan->diskon }}%</dt><dd>{{ format_rupiah($penjualan->bayar - $penjualan->total_harga) }}</dd>
            @endif
            <dt class="text-base font-semibold print:text-[16px]">Total</dt><dd class="text-base font-semibold print:text-[16px]">{{ format_rupiah($penjualan->bayar) }}</dd>
            <dt>Diterima</dt><dd>{{ format_rupiah($penjualan->diterima) }}</dd>
            <dt class="text-lg font-semibold print:text-[14px]">Kembalian</dt><dd class="text-lg font-semibold print:text-[14px]">{{ format_rupiah($penjualan->diterima - $penjualan->bayar) }}</dd>
        </dl>
        <p class="pt-5 text-center">Terima kasih</p>
    </article>
@endsection
