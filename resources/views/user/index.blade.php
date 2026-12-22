@extends('layouts.master')

@section('title', 'Pengguna')

@section('content')
    <div class="space-y-4" x-data="crud('{{ route('user.index') }}', { name: '', email: '', level: '0' }, @js($errors->any() ? old() : null))">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="text-muted-foreground">Kasir hanya bisa membuka halaman kasir dan riwayat transaksi.</p>
            <button class="btn-primary ml-auto" type="button" @click="buka()"><x-ikon nama="plus" /> Tambah</button>
        </div>

        <div class="card overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th class="w-24"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($user as $item)
                        <tr>
                            <td class="font-medium">{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td><span class="badge">{{ $item->level === App\Models\User::ADMIN ? 'Admin' : 'Kasir' }}</span></td>
                            <td>
                                <div class="flex justify-end gap-1">
                                    <button class="btn-icon" type="button" @click="buka(@js($item->only(['name', 'email', 'level'])), {{ $item->getKey() }})" aria-label="Ubah" title="Ubah"><x-ikon nama="pencil" /></button>
                                    <x-hapus :url="route('user.destroy', $item)" :pesan="'Akun '.$item->name.' akan dihapus.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-kosong kolom="4" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $user->links() }}

        <x-dialog-form judul="Pengguna">
            <x-field name="name" label="Nama" required maxlength="255" />
            <x-field name="email" label="Email" type="email" required maxlength="255" />
            <x-field name="level" label="Peran" type="select"><option value="0">Kasir</option><option value="1">Admin</option></x-field>
            <x-field name="password" label="Password" type="password" autocomplete="new-password" minlength="8" ::required="! id" ::placeholder="id ? 'Kosongkan jika tetap' : ''" />
        </x-dialog-form>
    </div>
@endsection
