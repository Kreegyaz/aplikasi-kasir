@extends('layouts.master')

@section('title', 'Produk')

@section('content')
    <div class="space-y-4" x-data="crud('{{ route('produk.index') }}', { nama_produk: '', id_kategori: '', merk: '', satuan: 'kg', harga_beli: '', harga_jual: '', diskon: 0, stok: 0, stok_awal: '', stok_minimum: 0 }, @js($errors->any() ? old() : null))">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-cari />
            <a href="{{ route('produk.index', request()->boolean('menipis') ? [] : ['menipis' => 1]) }}" @class(['btn-outline', 'border-primary text-primary' => request()->boolean('menipis')])><x-ikon nama="triangle-alert" /> Stok menipis</a>
            <button class="btn-primary ml-auto" type="button" @click="buka()"><x-ikon nama="plus" /> Tambah</button>
        </div>

        <div class="card overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="angka">Harga beli</th>
                        <th class="angka">Harga jual</th>
                        <th class="angka">Diskon</th>
                        <th class="angka">Stok</th>
                        <th class="w-24"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $item)
                        <tr>
                            <td><span class="font-medium">{{ $item->nama_produk }}</span><span class="block text-xs text-muted-foreground">{{ $item->merk }}</span></td>
                            <td><span class="badge">{{ $item->kategori->nama_kategori }}</span></td>
                            <td class="angka">{{ format_rupiah($item->harga_beli) }}</td>
                            <td class="angka">{{ format_rupiah($item->harga_jual) }}</td>
                            <td class="angka">{{ (int) $item->diskon }}%</td>
                            <td class="angka">
                                {{ format_jumlah($item->stok) }} {{ $item->satuan }}
                                @if ($item->stok <= $item->stok_minimum)
                                    <span class="badge ml-1 border-destructive/30 bg-destructive/5 text-destructive">{{ $item->stok > 0 ? 'Menipis' : 'Habis' }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex justify-end gap-1">
                                    <button class="btn-icon" type="button" @click="buka(@js($item->only(['nama_produk', 'id_kategori', 'merk', 'satuan', 'harga_beli', 'harga_jual', 'diskon', 'stok', 'stok_minimum']) + ['stok_awal' => $item->stok]), {{ $item->getKey() }})" aria-label="Ubah" title="Ubah"><x-ikon nama="pencil" /></button>
                                    <x-hapus :url="route('produk.destroy', $item)" :pesan="$item->nama_produk.' akan dihapus.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-kosong kolom="7" />
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $produk->links() }}

        <x-dialog-form judul="Produk">
            <x-field class="sm:col-span-2" name="nama_produk" label="Nama produk" required maxlength="255" />
            <x-field name="id_kategori" label="Kategori" type="select" required>
                <option value="">Pilih kategori</option>
                @foreach ($kategori as $id => $nama)
                    <option value="{{ $id }}">{{ $nama }}</option>
                @endforeach
            </x-field>
            <x-field name="merk" label="Merek" maxlength="255" />
            <x-field name="harga_beli" label="Harga beli" type="number" min="0" required rupiah />
            <x-field name="harga_jual" label="Harga jual" type="number" min="0" required rupiah />
            <x-field name="satuan" label="Satuan" list="daftar-satuan" required maxlength="20" />
            <datalist id="daftar-satuan"><option value="kg"><option value="sak"><option value="pcs"><option value="botol"></datalist>
            <x-field name="diskon" label="Diskon (%)" type="number" min="0" max="100" />
            <x-field name="stok" label="Stok saat ini" type="number" min="0" step="0.01" required />
            <x-field name="stok_minimum" label="Peringatan stok di bawah" type="number" min="0" step="0.01" required />
            <input type="hidden" name="stok_awal" :value="form.stok_awal">
        </x-dialog-form>
    </div>
@endsection
