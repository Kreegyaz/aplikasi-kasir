@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <form class="card space-y-4 p-6" method="post" action="{{ route('login') }}">
        @csrf
        <div class="space-y-1">
            <h1 class="text-xl font-semibold">Masuk</h1>
            <p class="text-muted-foreground">Gunakan akun yang dibuatkan admin toko.</p>
        </div>
        <div class="space-y-2">
            <label class="label" for="email">Email</label>
            <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
        </div>
        <div class="space-y-2">
            <label class="label" for="password">Password</label>
            <input class="input" id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')<p class="text-xs text-destructive">{{ $message }}</p>@enderror
        </div>
        <label class="flex min-h-12 items-center gap-3"><input class="size-6 accent-primary" type="checkbox" name="remember"> Ingat saya</label>
        <button class="btn-primary w-full">Masuk</button>
    </form>
@endsection
