@php
    // Menu harian selalu terlihat; yang jarang dipakai dilipat di "Menu lain".
    $menu = [
        ['penjualan.create', 'Kasir', 'shopping-cart', false],
        ['penjualan.index', 'Riwayat Penjualan', 'receipt-text', false],
        ['dashboard', 'Beranda', 'layout-dashboard', true],
        ['produk.index', 'Produk & Stok', 'package', true],
        ['pembelian.index', 'Pembelian', 'package-plus', true],
        ['pengeluaran.index', 'Pengeluaran', 'wallet', true],
        ['laporan', 'Laporan', 'chart-column', true],
    ];
    $lain = [
        ['kategori.index', 'Kategori', 'tags', true],
        ['supplier.index', 'Pemasok', 'truck', true],
        ['member.index', 'Pelanggan', 'users', true],
        ['user.index', 'Pengguna', 'user-cog', true],
        ['riwayat', 'Riwayat Perubahan', 'history', true],
        ['setting.edit', 'Pengaturan', 'settings', true],
    ];
    $rute = request()->route()?->getName();
    $aktif = ['penjualan.show' => 'penjualan.index', 'pembelian.create' => 'pembelian.index', 'pembelian.show' => 'pembelian.index'][$rute] ?? $rute;
@endphp
<div class="fixed inset-0 z-30 bg-black/50 lg:hidden" x-show="menu" x-cloak @click="menu = false"></div>
<aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r bg-sidebar transition-transform max-lg:-translate-x-full print:hidden" :class="menu && '!translate-x-0'">
    <div class="flex h-16 shrink-0 items-center gap-2 border-b px-4 font-semibold">
        <span class="flex size-7 shrink-0 items-center justify-center rounded-md bg-primary text-primary-foreground"><x-ikon nama="store" /></span>
        <span class="truncate">{{ $toko->nama_perusahaan }}</span>
    </div>
    <nav class="flex-1 overflow-y-auto p-3" aria-label="Menu utama">
        @foreach ($menu as $m)
            @if (! $m[3] || Gate::allows('admin'))
                <x-menu :m="$m" :aktif="$aktif" />
            @endif
        @endforeach
        @can('admin')
            <details class="group" @if (in_array($aktif, array_column($lain, 0))) open @endif>
                <summary class="flex h-12 cursor-pointer list-none items-center gap-3 rounded-md px-3 text-muted-foreground hover:bg-foreground/5"><x-ikon nama="chevron-right" class="transition-transform group-open:rotate-90" /> Menu lain</summary>
                @foreach ($lain as $m)
                    <x-menu :m="$m" :aktif="$aktif" />
                @endforeach
            </details>
        @endcan
    </nav>
    <div class="flex items-center gap-1 border-t p-3">
        <a class="min-w-0 flex-1 rounded-md px-2 py-1 hover:bg-foreground/5" href="{{ route('profile.edit') }}" title="Profil saya">
            <span class="block truncate font-medium">{{ auth()->user()->name }}</span>
            <span class="block text-xs text-muted-foreground">{{ Gate::allows('admin') ? 'Admin' : 'Kasir' }}</span>
        </a>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="btn-icon" aria-label="Keluar" title="Keluar"><x-ikon nama="log-out" /></button>
        </form>
    </div>
</aside>
