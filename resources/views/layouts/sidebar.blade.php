@php
    $menu = [
        'Utama' => [
            ['dashboard', 'Dashboard', 'layout-dashboard', true],
            ['penjualan.create', 'Kasir', 'shopping-cart', false],
            ['penjualan.index', 'Riwayat Transaksi', 'receipt-text', false],
        ],
        'Barang' => [
            ['produk.index', 'Produk & Stok', 'package', true],
            ['kategori.index', 'Kategori', 'tags', true],
            ['pembelian.index', 'Pembelian', 'package-plus', true],
            ['supplier.index', 'Supplier', 'truck', true],
        ],
        'Keuangan' => [
            ['pengeluaran.index', 'Pengeluaran', 'wallet', true],
            ['laporan', 'Laporan', 'chart-column', true],
        ],
        'Lainnya' => [
            ['member.index', 'Member', 'users', true],
            ['user.index', 'Pengguna', 'user-cog', true],
            ['setting.edit', 'Pengaturan', 'settings', true],
        ],
    ];
    $rute = request()->route()?->getName();
    $aktif = ['penjualan.show' => 'penjualan.index', 'pembelian.create' => 'pembelian.index', 'pembelian.show' => 'pembelian.index'][$rute] ?? $rute;
@endphp
<div class="fixed inset-0 z-30 bg-black/50 lg:hidden" x-show="menu" x-cloak @click="menu = false"></div>
<aside class="fixed inset-y-0 left-0 z-40 flex w-60 flex-col border-r bg-sidebar transition-transform max-lg:-translate-x-full print:hidden" :class="menu && '!translate-x-0'">
    <div class="flex h-14 shrink-0 items-center gap-2 border-b px-4 font-semibold">
        <span class="flex size-7 shrink-0 items-center justify-center rounded-md bg-primary text-primary-foreground"><x-ikon nama="store" /></span>
        <span class="truncate">{{ $toko->nama_perusahaan }}</span>
    </div>
    <nav class="flex-1 space-y-4 overflow-y-auto p-3" aria-label="Menu utama">
        @foreach ($menu as $grup => $daftar)
            @php($daftar = array_filter($daftar, fn ($m) => ! $m[3] || Gate::allows('admin')))
            @if ($daftar)
                <div class="space-y-0.5">
                    <p class="px-2 pb-1 text-xs font-medium text-muted-foreground">{{ $grup }}</p>
                    @foreach ($daftar as [$nama, $label, $ikon])
                        <a href="{{ route($nama) }}" @if ($aktif === $nama) aria-current="page" @endif
                            @class(['flex h-8 items-center gap-2 rounded-md px-2 transition-colors hover:bg-foreground/5', 'bg-primary/10 font-medium text-primary' => $aktif === $nama])>
                            <x-ikon :nama="$ikon" /> {{ $label }}
                        </a>
                    @endforeach
                </div>
            @endif
        @endforeach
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
