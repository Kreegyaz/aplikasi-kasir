@extends('layouts.master')

@section('title', 'Pengaturan Toko')

@section('content')
    <form class="card max-w-lg space-y-4 p-6" method="post" action="{{ route('setting.update') }}">
        @csrf
        @method('patch')
        <p class="text-muted-foreground">Data ini tampil di menu samping dan di nota.</p>
        <x-isian name="nama_perusahaan" label="Nama toko" :value="$setting->nama_perusahaan" required maxlength="255" />
        <x-isian name="alamat" label="Alamat" :value="$setting->alamat" maxlength="1000" />
        <x-isian name="telepon" label="Telepon" type="tel" :value="$setting->telepon" maxlength="30" />
        <button class="btn-primary">Simpan</button>
    </form>
@endsection
