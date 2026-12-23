@extends('layouts.master')

@section('title', 'Member')

@section('content')
    <div class="space-y-4" x-data="crud('{{ route('member.index') }}', { nama: '', telepon: '', alamat: '' }, @js($errors->any() ? old() : null))">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-cari />
            <button class="btn-primary ml-auto" type="button" @click="buka()"><x-ikon nama="plus" /> Tambah</button>
        </div>

        <div class="card overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th class="w-24"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($member as $item)
                        <tr>
                            <td class="tabular-nums text-muted-foreground">{{ $item->kode_member }}</td>
                            <td class="font-medium">{{ $item->nama }}</td>
                            <td class="tabular-nums">{{ $item->telepon }}</td>
                            <td>{{ $item->alamat ?? '-' }}</td>
                            <td>
                                <div class="flex justify-end gap-1">
                                    <button class="btn-icon" type="button" @click="buka(@js($item->only(['nama', 'telepon', 'alamat'])), {{ $item->getKey() }})" aria-label="Ubah" title="Ubah"><x-ikon nama="pencil" /></button>
                                    <x-hapus :url="route('member.destroy', $item)" :pesan="$item->nama.' akan dihapus.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-kosong kolom="5" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $member->links() }}

        <x-dialog-form judul="Member">
            <x-field name="nama" label="Nama" required maxlength="255" />
            <x-field name="telepon" label="Telepon" type="tel" required maxlength="30" />
            <x-field class="sm:col-span-2" name="alamat" label="Alamat" type="textarea" maxlength="1000" />
        </x-dialog-form>
    </div>
@endsection
