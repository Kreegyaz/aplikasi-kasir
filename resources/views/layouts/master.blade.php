<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ $toko->nama_perusahaan }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ menu: false }">
    @include('layouts.sidebar')

    <div class="lg:pl-60 print:pl-0">
        <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b bg-background px-4 lg:px-6 print:hidden">
            <button class="btn-icon lg:hidden" type="button" @click="menu = true" aria-label="Buka menu"><x-ikon nama="menu" /></button>
            <h1 class="truncate text-base font-semibold">@yield('title')</h1>
            <div class="ml-auto flex gap-2">@yield('aksi')</div>
        </header>

        <main class="space-y-4 p-4 lg:p-6 print:p-0">
            @foreach (['sukses' => 'circle-check', 'gagal' => 'triangle-alert'] as $jenis => $ikon)
                @if (session($jenis))
                    <div role="status" @class(['flex items-center gap-2 rounded-lg border px-4 py-3 print:hidden', 'border-primary/30 bg-primary/5 text-primary' => $jenis === 'sukses', 'border-destructive/30 bg-destructive/5 text-destructive' => $jenis === 'gagal'])>
                        <x-ikon :nama="$ikon" /> {{ session($jenis) }}
                    </div>
                @endif
            @endforeach

            @yield('content')
        </main>
    </div>

    <dialog class="dialog max-w-md" id="konfirmasi" aria-labelledby="judul-konfirmasi">
        <h2 class="text-lg font-semibold" id="judul-konfirmasi">Anda yakin?</h2>
        <p class="mt-2 text-muted-foreground"></p>
        <form class="mt-6 flex justify-end gap-2" method="dialog">
            <button class="btn-outline" value="">Batal</button>
            <button class="btn-destructive" value="ya">Ya, lanjutkan</button>
        </form>
    </dialog>
</body>
</html>
