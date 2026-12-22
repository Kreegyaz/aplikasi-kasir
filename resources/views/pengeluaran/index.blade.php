@extends('layouts.master')

@section('title', 'Pengeluaran')

@section('content')
    <div class="space-y-4" x-data="crud('{{ route('pengeluaran.index') }}', { tanggal: '{{ today()->toDateString() }}', deskripsi: '', nominal: '' }, @js($errors->any() ? old() : null))">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-cari />
            <button class="btn-primary ml-auto" type="button" @click="buka()"><x-ikon nama="plus" /> Tambah</button>
        </div>

        <div class="card overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th class="angka">Nominal</th>
                        <th class="w-24"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengeluaran as $item)
                        <tr>
                            <td class="whitespace-nowrap">{{ tanggal_indonesia($item->tanggal) }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td class="angka font-medium">{{ format_rupiah($item->nominal) }}</td>
                            <td>
                                <div class="flex justify-end gap-1">
                                    <button class="btn-icon" type="button" @click="buka(@js($item->only(['tanggal', 'deskripsi', 'nominal'])), {{ $item->getKey() }})" aria-label="Ubah" title="Ubah"><x-ikon nama="pencil" /></button>
                                    <x-hapus :url="route('pengeluaran.destroy', $item)" :pesan="'Pengeluaran '.format_rupiah($item->nominal).' akan dihapus.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-kosong kolom="4" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pengeluaran->links() }}

        <x-dialog-form judul="Pengeluaran">
            <x-field name="tanggal" label="Tanggal" type="date" required max="{{ today()->toDateString() }}" />
            <x-field name="nominal" label="Nominal" type="number" min="1" required rupiah />
            <x-field class="sm:col-span-2" name="deskripsi" label="Deskripsi" type="textarea" required maxlength="1000" />
        </x-dialog-form>
    </div>
@endsection
