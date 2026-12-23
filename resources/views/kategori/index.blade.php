@extends('layouts.master')

@section('title', 'Kategori')

@section('content')
    <div class="space-y-4" x-data="crud('{{ route('kategori.index') }}', { nama_kategori: '' }, @js($errors->any() ? old() : null))">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-cari />
            <button class="btn-primary ml-auto" type="button" @click="buka()"><x-ikon nama="plus" /> Tambah</button>
        </div>

        <div class="card overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th class="angka">Jumlah produk</th>
                        <th class="w-60"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td class="font-medium">{{ $item->nama_kategori }}</td>
                            <td class="angka">{{ $item->produk_count }}</td>
                            <td>
                                <div class="flex justify-end gap-3">
                                    <button class="btn-outline" type="button" @click="buka(@js($item->only(['nama_kategori'])), {{ $item->getKey() }})" ><x-ikon nama="pencil" /> Ubah</button>
                                    <x-hapus :url="route('kategori.destroy', $item)" :pesan="'Kategori '.$item->nama_kategori.' akan dihapus.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-kosong kolom="3" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $kategori->links() }}

        <x-dialog-form judul="Kategori">
            <x-field class="sm:col-span-2" name="nama_kategori" label="Nama kategori" required maxlength="255" />
        </x-dialog-form>
    </div>
@endsection
