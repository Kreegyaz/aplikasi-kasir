@extends('layouts.master')

@section('title', 'Pemasok')

@section('content')
    <div class="space-y-4" x-data="crud('{{ route('supplier.index') }}', { nama: '', telepon: '', alamat: '' }, @js($errors->any() ? old() : null))">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-cari />
            <button class="btn-primary ml-auto" type="button" @click="buka()"><x-ikon nama="plus" /> Tambah</button>
        </div>

        <div class="card overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th class="w-60"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($supplier as $item)
                        <tr>
                            <td class="font-medium">{{ $item->nama }}</td>
                            <td class="tabular-nums">{{ $item->telepon }}</td>
                            <td>{{ $item->alamat ?? '-' }}</td>
                            <td>
                                <div class="flex justify-end gap-3">
                                    <button class="btn-outline" type="button" @click="buka(@js($item->only(['nama', 'telepon', 'alamat'])), {{ $item->getKey() }})" ><x-ikon nama="pencil" /> Ubah</button>
                                    <x-hapus :url="route('supplier.destroy', $item)" :pesan="$item->nama.' akan dihapus.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-kosong kolom="4" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $supplier->links() }}

        <x-dialog-form judul="Pemasok">
            <x-field name="nama" label="Nama" required maxlength="255" />
            <x-field name="telepon" label="Telepon" type="tel" required maxlength="30" />
            <x-field class="sm:col-span-2" name="alamat" label="Alamat" type="textarea" maxlength="1000" />
        </x-dialog-form>
    </div>
@endsection
