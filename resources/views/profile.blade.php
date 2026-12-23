@extends('layouts.master')

@section('title', 'Profil Saya')

@section('content')
    <form class="card max-w-lg space-y-4 p-6" method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')
        <x-isian name="name" label="Nama" :value="auth()->user()->name" required maxlength="255" />
        <x-isian name="email" label="Email" type="email" :value="auth()->user()->email" required maxlength="255" />
        <p class="border-t pt-4 text-muted-foreground">Isi bagian ini hanya kalau ingin mengganti password.</p>
        <x-isian name="current_password" label="Password sekarang" type="password" autocomplete="current-password" />
        <x-isian name="password" label="Password baru" type="password" autocomplete="new-password" minlength="8" />
        <x-isian name="password_confirmation" label="Ulangi password baru" type="password" autocomplete="new-password" />
        <button class="btn-primary">Simpan</button>
    </form>
@endsection
