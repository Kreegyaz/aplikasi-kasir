<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ $toko->nama_perusahaan }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-muted p-4">
    <main class="w-full max-w-md">
        <div class="mb-6 flex items-center justify-center gap-2 text-lg font-semibold">
            <span class="flex size-8 items-center justify-center rounded-lg bg-primary text-primary-foreground"><x-ikon nama="store" /></span>
            {{ $toko->nama_perusahaan }}
        </div>
        @yield('content')
    </main>
</body>
</html>
