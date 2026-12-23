@extends('layouts.master')

@section('title', 'Riwayat Penjualan')

@section('content')
    <form class="flex flex-wrap items-center gap-3">
        <input class="input w-52" type="date" name="tanggal" value="{{ request('tanggal') }}" aria-label="Tanggal">
        <button class="btn-outline">Tampilkan</button>
        @if (request('tanggal'))
            <a class="btn-outline" href="{{ route('penjualan.index') }}">Semua</a>
        @endif
    </form>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th>No. nota</th>
                    <th>Waktu</th>
                    <th>Pembeli</th>
                    <th>Kasir</th>
                    <th class="angka">Jenis barang</th>
                    <th class="angka">Total</th>
                    <th class="w-28"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penjualan as $item)
                    <tr>
                        <td class="font-medium">#{{ $item->id_penjualan }}</td>
                        <td class="whitespace-nowrap">{{ tanggal_indonesia($item->created_at, 'd M Y, H:i') }}</td>
                        <td>{{ $item->member->nama ?? 'Umum' }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td class="angka">{{ $item->total_item }}</td>
                        <td class="angka font-medium">{{ format_rupiah($item->bayar) }}</td>
                        <td><a class="btn-outline" href="{{ route('penjualan.show', $item) }}">Lihat<span class="sr-only"> #{{ $item->id_penjualan }}</span></a></td>
                    </tr>
                @empty
                    <x-kosong kolom="7">Belum ada transaksi.</x-kosong>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $penjualan->links() }}
@endsection
