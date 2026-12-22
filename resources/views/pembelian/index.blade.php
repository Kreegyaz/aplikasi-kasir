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
                    <th>Supplier</th>
                    <th class="angka">Jenis barang</th>
                    <th class="angka">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pembelian as $item)
                    <tr>
                        <td><a class="font-medium text-primary underline-offset-4 hover:underline" href="{{ route('pembelian.show', $item) }}">#{{ $item->id_pembelian }}</a></td>
                        <td class="whitespace-nowrap">{{ tanggal_indonesia($item->tanggal) }}</td>
                        <td>{{ $item->supplier->nama }}</td>
                        <td class="angka">{{ $item->total_item }}</td>
                        <td class="angka font-medium">{{ format_rupiah($item->bayar) }}</td>
                    </tr>
                @empty
                    <x-kosong kolom="5">Belum ada pembelian.</x-kosong>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pembelian->links() }}
@endsection
