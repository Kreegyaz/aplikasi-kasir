@extends('layouts.master')

@section('title', 'Riwayat Transaksi')

@section('content')
    <form class="flex flex-wrap items-center gap-2">
        <input class="input w-44" type="date" name="tanggal" value="{{ request('tanggal') }}" aria-label="Tanggal">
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
                </tr>
            </thead>
            <tbody>
                @forelse ($penjualan as $item)
                    <tr>
                        <td><a class="font-medium text-primary underline-offset-4 hover:underline" href="{{ route('penjualan.show', $item) }}">#{{ $item->id_penjualan }}</a></td>
                        <td class="whitespace-nowrap">{{ tanggal_indonesia($item->created_at, 'd M Y, H:i') }}</td>
                        <td>{{ $item->member->nama ?? 'Umum' }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td class="angka">{{ $item->total_item }}</td>
                        <td class="angka font-medium">{{ format_rupiah($item->bayar) }}</td>
                    </tr>
                @empty
                    <x-kosong kolom="6">Belum ada transaksi.</x-kosong>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $penjualan->links() }}
@endsection
