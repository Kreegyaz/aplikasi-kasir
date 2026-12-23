@extends('layouts.master')

@section('title', 'Pembelian Baru')

@section('content')
    <form class="max-w-5xl space-y-4" method="post" action="{{ route('pembelian.store') }}" @submit="mengirim = true"
        x-data="keranjang({ produk: @js($produk), batasiStok: false, lama: @js(old('items')), diskon: @js((int) old('diskon')) })">
        @csrf
        @if ($errors->any())
            <p class="rounded-lg border border-destructive/30 bg-destructive/5 px-4 py-3 text-destructive" role="alert">{{ $errors->first() }}</p>
        @endif
        <div class="card grid gap-4 p-4 sm:grid-cols-3">
            <div class="space-y-2">
                <label class="label" for="id_supplier">Pemasok</label>
                <select class="input" id="id_supplier" name="id_supplier" required>
                    <option value="">Pilih pemasok</option>
                    @foreach ($supplier as $id => $nama)
                        <option value="{{ $id }}" @selected(old('id_supplier') == $id)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-2">
                <label class="label" for="tanggal">Tanggal</label>
                <input class="input" id="tanggal" name="tanggal" type="date" required max="{{ today()->toDateString() }}" value="{{ old('tanggal', today()->toDateString()) }}">
            </div>
            <div class="space-y-2">
                <label class="label" for="tambah-produk">Tambah produk</label>
                <select class="input" id="tambah-produk" @change="tambah(produk.find((p) => p.id == $el.value)); $el.value = ''">
                    <option value="">Pilih produk</option>
                    @foreach ($produk as $p)
                        <option value="{{ $p['id'] }}">{{ $p['nama'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="card overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="w-52">Harga beli</th>
                        <th class="w-36">Jumlah</th>
                        <th class="angka">Subtotal</th>
                        <th class="w-16"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(item, i) in items" :key="item.id">
                        <tr>
                            <td>
                                <input type="hidden" :name="`items[${i}][id_produk]`" :value="item.id">
                                <span class="font-medium" x-text="item.nama"></span>
                                <span class="block text-xs text-muted-foreground" x-text="`Stok ${item.stok.toLocaleString('id-ID')} ${item.satuan}`"></span>
                            </td>
                            <td><input class="input tabular-nums" type="text" inputmode="numeric" autocomplete="off" required x-uang="item.harga" :aria-label="`Harga beli ${item.nama}`"><input type="hidden" :name="`items[${i}][harga]`" :value="item.harga"></td>
                            <td><input class="input" type="number" step="0.01" min="0.01" required :name="`items[${i}][jumlah]`" x-model="item.jumlah" :aria-label="`Jumlah ${item.nama}`"></td>
                            <td class="angka font-medium" x-text="rupiah(subtotal(item))"></td>
                            <td><button class="btn-icon" type="button" @click="items.splice(i, 1)" :aria-label="`Hapus ${item.nama}`"><x-ikon nama="x" /></button></td>
                        </tr>
                    </template>
                    <tr x-show="! items.length"><td class="py-12 text-center text-muted-foreground" colspan="5">Pilih produk yang dibeli.</td></tr>
                </tbody>
            </table>
        </div>

        <div class="card flex flex-wrap items-end justify-between gap-4 p-4">
            <div class="w-32 space-y-2">
                <label class="label" for="diskon">Diskon (%)</label>
                <input class="input" id="diskon" name="diskon" type="number" min="0" max="100" x-model="diskon">
            </div>
            <div class="flex items-center gap-4">
                <p class="text-right"><span class="block text-muted-foreground">Total bayar</span><span class="text-2xl font-semibold tabular-nums" x-text="rupiah(bayar)"></span></p>
                <button class="btn-primary" :disabled="! items.length || mengirim">Simpan pembelian</button>
            </div>
        </div>
    </form>
@endsection
