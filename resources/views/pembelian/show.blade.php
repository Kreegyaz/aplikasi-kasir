@extends('layouts.master')

@section('title', 'Pembelian #'.$pembelian->id_pembelian)

@section('aksi')
    <form method="post" action="{{ route('pembelian.destroy', $pembelian) }}" data-konfirmasi="Pembelian #{{ $pembelian->id_pembelian }} akan dihapus dan stok barangnya dikurangi.">
        @csrf
        @method('delete')
        <button class="btn-outline text-destructive">Batalkan</button>
    </form>
@endsection

@section('content')
    <p class="text-muted-foreground">{{ $pembelian->supplier->nama }} · {{ tanggal_indonesia($pembelian->tanggal, 'l, d F Y') }}</p>
    <div class="card max-w-4xl overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="angka">Harga beli</th>
                    <th class="angka">Jumlah</th>
                    <th class="angka">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pembelian->detail as $d)
                    <tr>
                        <td class="font-medium">{{ $d->produk->nama_produk }}</td>
                        <td class="angka">{{ format_rupiah($d->harga_beli) }}</td>
                        <td class="angka">{{ format_jumlah($d->jumlah) }} {{ $d->produk->satuan }}</td>
                        <td class="angka">{{ format_rupiah($d->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="border-t font-medium">
                <tr>
                    <td colspan="3">Total setelah diskon {{ $pembelian->diskon }}%</td>
                    <td class="angka">{{ format_rupiah($pembelian->bayar) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
