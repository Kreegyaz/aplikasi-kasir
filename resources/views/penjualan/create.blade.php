@extends('layouts.master')

@section('title', 'Kasir')

@section('content')
    <form class="grid items-start gap-4 lg:grid-cols-[1fr_24rem]" method="post" action="{{ route('penjualan.store') }}" @submit="mengirim = true"
        x-data="keranjang({ produk: @js($produk), batasiStok: true, lama: @js(old('items')), diskon: @js((int) old('diskon')), diterima: @js(old('diterima')) })">
        @csrf
        <section class="space-y-4" aria-label="Daftar produk">
            <div class="relative">
                <x-ikon nama="search" class="absolute left-3 top-2.5 text-muted-foreground" />
                <input class="input pl-9" type="search" x-model="cari" placeholder="Cari produk, lalu tekan Enter untuk menambah" aria-label="Cari produk" autofocus @keydown.enter.prevent="tambah(hasil[0]); cari = ''">
            </div>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-4">
                <template x-for="p in hasil" :key="p.id">
                    <button class="card flex flex-col gap-1 p-3 text-left transition-colors hover:border-primary/50 hover:bg-accent disabled:pointer-events-none disabled:opacity-50" type="button" @click="tambah(p)" :disabled="p.stok <= 0">
                        <span class="font-medium" x-text="p.nama"></span>
                        <span class="text-xs text-muted-foreground" x-text="p.merk"></span>
                        <span class="mt-auto pt-2 font-semibold tabular-nums"><span x-text="rupiah(p.harga)"></span><span class="text-xs font-normal text-muted-foreground" x-text="' / ' + p.satuan"></span></span>
                        <span class="flex items-center justify-between text-xs text-muted-foreground">
                            <span x-text="p.stok > 0 ? `Stok ${p.stok.toLocaleString('id-ID')}` : 'Stok habis'"></span>
                            <span class="badge" x-show="p.diskon > 0" x-text="`-${p.diskon}%`"></span>
                        </span>
                    </button>
                </template>
            </div>
            <p class="py-12 text-center text-muted-foreground" x-show="! hasil.length" x-cloak>Produk tidak ditemukan.</p>
        </section>

        <section class="card lg:sticky lg:top-20" aria-label="Keranjang">
            <h2 class="border-b p-4 font-semibold">Keranjang</h2>
            @if ($errors->any())
                <p class="border-b bg-destructive/5 px-4 py-3 text-destructive" role="alert">{{ $errors->first() }}</p>
            @endif
            <div class="max-h-[40vh] divide-y overflow-y-auto">
                <p class="px-4 py-10 text-center text-muted-foreground" x-show="! items.length">Pilih produk untuk memulai.</p>
                <template x-for="(item, i) in items" :key="item.id">
                    <div class="space-y-2 px-4 py-3">
                        <input type="hidden" :name="`items[${i}][id_produk]`" :value="item.id">
                        <div class="flex items-start justify-between gap-2">
                            <span class="font-medium" x-text="item.nama"></span>
                            <button class="btn-icon -mr-2 -mt-1" type="button" @click="items.splice(i, 1)" :aria-label="`Hapus ${item.nama}`"><x-ikon nama="x" /></button>
                        </div>
                        <div class="flex items-center gap-1">
                            <button class="btn-icon border" type="button" @click="ubah(item, -1)" aria-label="Kurangi"><x-ikon nama="minus" /></button>
                            <input class="input h-8 w-20 text-center tabular-nums" type="number" step="0.01" min="0.01" :max="item.stok" required :name="`items[${i}][jumlah]`" x-model="item.jumlah" :aria-label="`Jumlah ${item.nama}`">
                            <button class="btn-icon border" type="button" @click="ubah(item, 1)" aria-label="Tambah"><x-ikon nama="plus" /></button>
                            <span class="text-xs text-muted-foreground" x-text="item.satuan"></span>
                            <span class="ml-auto font-medium tabular-nums" x-text="rupiah(subtotal(item))"></span>
                        </div>
                    </div>
                </template>
            </div>
            <div class="space-y-3 border-t p-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="label" for="id_member">Member</label>
                        <select class="input" id="id_member" name="id_member">
                            <option value="">Umum</option>
                            @foreach ($member as $m)
                                <option value="{{ $m->id_member }}" @selected(old('id_member') == $m->id_member)>{{ $m->nama }} ({{ $m->kode_member }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="label" for="diskon">Diskon (%)</label>
                        <input class="input" id="diskon" name="diskon" type="number" min="0" max="100" x-model="diskon">
                    </div>
                </div>
                <div class="flex items-baseline justify-between border-t pt-3">
                    <span class="font-medium">Total bayar</span>
                    <span class="text-2xl font-semibold tabular-nums" x-text="rupiah(bayar)"></span>
                </div>
                <div class="space-y-1.5">
                    <label class="label" for="diterima">Uang diterima</label>
                    <div class="flex gap-2">
                        <input class="input" id="diterima" name="diterima" type="number" required :min="bayar" x-model="diterima">
                        <button class="btn-outline" type="button" @click="diterima = bayar">Uang pas</button>
                    </div>
                    <p class="text-xs text-muted-foreground" x-text="rupiah(diterima)"></p>
                </div>
                <div class="flex justify-between font-medium">
                    <span>Kembalian</span>
                    <span class="tabular-nums" x-text="rupiah(Math.max(0, diterima - bayar))"></span>
                </div>
                <button class="btn-primary h-10 w-full" :disabled="! items.length || mengirim">Simpan transaksi</button>
            </div>
        </section>
    </form>
@endsection
