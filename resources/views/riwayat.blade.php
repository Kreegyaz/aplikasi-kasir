@extends('layouts.master')

@section('title', 'Riwayat Perubahan')

@section('content')
    <p class="text-muted-foreground">Catatan setiap data yang ditambah, diubah, dihapus, atau dibatalkan. Catatan ini tidak bisa diubah dari aplikasi.</p>
    <form class="flex flex-wrap items-center gap-3">
        <input class="input w-52" type="date" name="tanggal" value="{{ request('tanggal') }}" aria-label="Tanggal">
        <input class="input w-full sm:w-72" type="search" name="cari" value="{{ request('cari') }}" placeholder="Nama barang atau orang" aria-label="Cari">
        <button class="btn-outline">Tampilkan</button>
        @if (request('tanggal') || request('cari'))
            <a class="btn-outline" href="{{ route('riwayat') }}">Semua</a>
        @endif
    </form>
    <div class="card overflow-x-auto">
        <table class="table [&_td]:align-top">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Oleh</th>
                    <th>Kejadian</th>
                    <th>Rincian</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $r)
                    <tr>
                        <td class="whitespace-nowrap">{{ tanggal_indonesia($r->created_at, 'd M Y, H:i') }}</td>
                        <td>{{ $r->nama_user }}</td>
                        <td>
                            <span @class(['badge', 'border-destructive/30 bg-destructive/5 text-destructive' => in_array($r->aksi, ['hapus', 'batal'])])>{{ ucfirst($r->aksi) }}</span>
                            <span class="mt-1 block font-medium">{{ $r->objek }}</span>
                        </td>
                        <td>
                            <ul>
                                @foreach ($r->perubahan as $label => [$lama, $baru])
                                    <li><span class="text-muted-foreground">{{ $label }}:</span>
                                        @if ($r->aksi === 'ubah')
                                            @if ($label !== 'Password'){{ $lama ?? '(kosong)' }} → @endif<strong class="font-semibold">{{ $baru ?? '(kosong)' }}</strong>
                                        @else
                                            {{ $baru ?? $lama }}
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @empty
                    <x-kosong kolom="4">Belum ada perubahan yang tercatat.</x-kosong>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $riwayat->links() }}
@endsection
