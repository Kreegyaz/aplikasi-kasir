@extends('layouts.master')

@section('title', 'Kasir')

@section('content')
    <form class="grid items-start gap-4 lg:grid-cols-[1fr_26rem]" method="post" action="{{ route('penjualan.store') }}" @submit="mengirim = true"
        x-data="keranjang({ produk: @js($produk), batasiStok: true, lama: @js(old('items')), diskon: @js((int) old('diskon')), diterima: @js(old('diterima')) })">
        @csrf
        <section class="space-y-4" aria-label="Daftar produk">
            <div class="relative">
                <x-ikon nama="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground" />
                <input class="input pl-11" type="search" x-model="cari" placeholder="Cari nama barang" aria-label="Cari produk" autofocus @keydown.enter.prevent="tambah(hasil[0]); cari = ''">
            </div>
            <div class="grid grid-cols-2 gap-3 2xl:grid-cols-4 md:grid-cols-3">
                <template x-for="p in hasil" :key="p.id">
                    <button class="card flex flex-col gap-1 p-4 text-left transition-colors hover:border-primary/50 hover:bg-accent disabled:pointer-events-none disabled:opacity-50" type="button" @click="tambah(p)" :disabled="p.stok <= 0">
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

        <section class="card flex flex-col lg:sticky lg:top-20 lg:max-h-[calc(100vh-6rem)]" aria-label="Keranjang">
            <h2 class="border-b px-4 py-2 font-semibold">Keranjang</h2>
            @if ($errors->any())
                <p class="border-b bg-destructive/5 px-4 py-3 text-destructive" role="alert">{{ $errors->first() }}</p>
            @endif
            <div class="divide-y overflow-y-auto max-lg:max-h-[40vh] lg:min-h-28 lg:flex-1" x-ref="daftar">
                <p class="px-4 py-8 text-center text-muted-foreground" x-show="! items.length">Pilih produk untuk memulai.</p>
                <template x-for="(item, i) in items" :key="item.id">
                    <div class="px-4 py-2">
                        <input type="hidden" :name="`items[${i}][id_produk]`" :value="item.id">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-medium" x-text="item.nama"></span>
                            <button class="btn-icon -mr-2" type="button" @click="items.splice(i, 1)" :aria-label="`Hapus ${item.nama}`"><x-ikon nama="x" /></button>
                        </div>
                        <div class="flex items-center gap-2">
                            <button class="btn-icon border border-input" type="button" @click="ubah(item, -1)" aria-label="Kurangi"><x-ikon nama="minus" /></button>
                            <input class="input w-20 !px-1 text-center tabular-nums" type="number" step="0.01" min="0.01" :max="item.stok" required :name="`items[${i}][jumlah]`" x-model="item.jumlah" :aria-label="`Jumlah ${item.nama}`">
                            <button class="btn-icon border border-input" type="button" @click="ubah(item, 1)" aria-label="Tambah"><x-ikon nama="plus" /></button>
                            <span class="text-xs text-muted-foreground" x-text="item.satuan"></span>
                            <span class="ml-auto whitespace-nowrap font-semibold tabular-nums" x-text="rupiah(subtotal(item))"></span>
                        </div>
                    </div>
                </template>
            </div>
            <div class="space-y-2 border-t px-4 py-3">
                <details class="group" x-ref="lain" @if (old('id_member') || old('diskon')) open @endif>
                    <summary class="-mx-2 flex h-12 cursor-pointer list-none items-center gap-2 rounded-md px-2 text-muted-foreground hover:bg-accent"><x-ikon nama="chevron-right" class="transition-transform group-open:rotate-90" /> Pelanggan &amp; diskon<span class="ml-auto font-medium text-foreground" x-show="diskon > 0" x-text="`-${diskon}%`"></span></summary>
                    <div class="grid grid-cols-2 gap-3 pb-2">
                        <div class="space-y-1.5">
                            <label class="label" for="id_member">Pelanggan</label>
                            <select class="input" id="id_member" name="id_member">
                                <option value="">Umum</option>
                                @foreach ($member as $m)
                                    <option value="{{ $m->id_member }}" @selected(old('id_member') == $m->id_member)>{{ $m->nama }} ({{ $m->kode_member }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="label" for="diskon">Diskon (%)</label>
                            <input class="input" id="diskon" name="diskon" type="number" min="0" max="100" x-model="diskon" @invalid="$refs.lain.open = true">
                        </div>
                    </div>
                </details>
                <div class="flex items-baseline justify-between">
                    <span class="font-medium">Total bayar</span>
                    <span class="text-3xl font-semibold tabular-nums" x-text="rupiah(bayar)"></span>
                </div>
                <div class="flex items-center gap-3">
                    <label class="label w-24 shrink-0" for="diterima">Uang diterima</label>
                    <div class="flex-1"><x-uang name="diterima" model="diterima" required x-effect="$el.setCustomValidity(kurang ? 'Uang diterima masih kurang.' : '')" /></div>
                </div>
                <div class="flex gap-2" x-show="items.length">
                    <button class="btn-outline flex-1 !px-2" type="button" @click="diterima = bayar">Uang pas</button>
                    <template x-for="uang in pecahan" :key="uang">
                        <button class="btn-outline flex-1 !px-2 tabular-nums" type="button" @click="diterima = uang" x-text="uang.toLocaleString('id-ID')" :aria-label="`Uang diterima ${rupiah(uang)}`"></button>
                    </template>
                </div>
                <div class="flex items-baseline justify-between font-medium" :class="kurang ? 'text-destructive' : 'text-primary'" aria-live="polite">
                    <span x-text="kurang ? 'Uang kurang' : 'Kembalian'"></span>
                    <span class="text-2xl font-semibold tabular-nums" x-text="rupiah(diterima === '' ? 0 : Math.abs(diterima - bayar))"></span>
                </div>
                <button class="btn-primary h-14 w-full text-base" :disabled="! items.length || mengirim">Simpan transaksi</button>
            </div>
        </section>
    </form>
@endsection
