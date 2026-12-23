@extends('layouts.master')

@section('title', 'Pembelian')

@section('aksi')
    <a class="btn-primary" href="{{ route('pembelian.create') }}"><x-ikon nama="plus" /> Pembelian baru</a>
@endsection

@section('content')
    <div class="card overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Pemasok</th>
                    <th class="angka">Jenis barang</th>
                    <th class="angka">Total</th>
                    <th class="w-28"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pembelian as $item)
                    <tr>
                        <td class="font-medium">#{{ $item->id_pembelian }}</td>
                        <td class="whitespace-nowrap">{{ tanggal_indonesia($item->tanggal) }}</td>
                        <td>{{ $item->supplier->nama }}</td>
                        <td class="angka">{{ $item->total_item }}</td>
                        <td class="angka font-medium">{{ format_rupiah($item->bayar) }}</td>
                        <td><a class="btn-outline" href="{{ route('pembelian.show', $item) }}">Lihat<span class="sr-only"> #{{ $item->id_pembelian }}</span></a></td>
                    </tr>
                @empty
                    <x-kosong kolom="6">Belum ada pembelian.</x-kosong>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pembelian->links() }}
@endsection
