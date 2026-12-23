<?php

use App\Http\Helpers\Laporan;
use App\Models\Kategori;
use App\Models\Member;
use App\Models\Pembelian;
use App\Models\Pengeluaran;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Supplier;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->admin()->create());
    $this->produk = Kategori::create(['nama_kategori' => 'Pakan'])->produk()->create([
        'nama_produk' => 'Dedak', 'satuan' => 'kg', 'harga_beli' => 3000, 'harga_jual' => 5000, 'diskon' => 10, 'stok' => 10,
    ]);
    $this->jual = fn ($jumlah, $diterima = 100000, $diskon = 0) => $this->post('/penjualan', [
        'diskon' => $diskon, 'diterima' => $diterima,
        'items' => [['id_produk' => $this->produk->id_produk, 'jumlah' => $jumlah]],
    ]);
});

test('penjualan eceran mengurangi stok dan menghitung diskon', function () {
    ($this->jual)(2.5, 100000, 20)->assertSessionHasNoErrors()->assertRedirect('/penjualan/'.Penjualan::max('id_penjualan'))
        ->assertSessionHas('sukses', 'Transaksi tersimpan. Kembalian Rp 91.000.');

    // 5000 x 2,5 = 12.500, diskon produk 10% = 11.250, diskon nota 20% = 9.000
    expect(Penjualan::first())->total_harga->toEqual(11250)->bayar->toEqual(9000);
    expect($this->produk->fresh()->stok)->toBe(7.5);
    $this->get('/penjualan/'.Penjualan::max('id_penjualan'))->assertOk()->assertSee('2,5 kg')->assertSee('Rp 91.000');
});

test('penjualan ditolak kalau stok atau uang kurang', function () {
    ($this->jual)(10.5)->assertSessionHasErrors('items');
    ($this->jual)(1, 4499)->assertSessionHasErrors('diterima');
    ($this->jual)(0)->assertSessionHasErrors('items.0.jumlah');

    expect(Penjualan::count())->toBe(0);
    expect($this->produk->fresh()->stok)->toBe(10.0);
});

test('membatalkan penjualan mengembalikan stok', function () {
    ($this->jual)(4);
    $this->delete('/penjualan/'.Penjualan::max('id_penjualan'))->assertRedirect('/penjualan');

    expect($this->produk->fresh()->stok)->toBe(10.0);
    $this->assertDatabaseEmpty('detail_penjualan');
});

test('pembelian menambah stok, memperbarui harga beli, dan bisa dibatalkan', function () {
    $supplier = Supplier::create(['nama' => 'CV', 'telepon' => '1']);
    $this->post('/pembelian', [
        'id_supplier' => $supplier->id_supplier, 'tanggal' => today()->toDateString(), 'diskon' => 10,
        'items' => [['id_produk' => $this->produk->id_produk, 'jumlah' => 200, 'harga' => 4000]],
    ])->assertSessionHasNoErrors()->assertRedirect('/pembelian/'.Pembelian::max('id_pembelian'));

    expect($this->produk->fresh())->stok->toBe(210.0)->harga_beli->toEqual(3600);
    expect(Pembelian::first()->bayar)->toEqual(720000);
    $this->get('/pembelian/'.Pembelian::max('id_pembelian'))->assertOk();
    $this->get('/pembelian')->assertOk()->assertSee('Rp 720.000');

    ($this->jual)(50, 1000000);
    $this->delete('/pembelian/'.Pembelian::max('id_pembelian'))->assertSessionHas('gagal');
    expect($this->produk->fresh()->stok)->toBe(160.0);

    $this->delete('/penjualan/'.Penjualan::max('id_penjualan'));
    $this->delete('/pembelian/'.Pembelian::max('id_pembelian'))->assertSessionHas('sukses');
    expect($this->produk->fresh()->stok)->toBe(10.0);
});

test('laporan menghitung laba dari harga modal saat terjual', function () {
    ($this->jual)(2);
    $this->produk->update(['harga_beli' => 9999]);
    Pengeluaran::create(['tanggal' => today()->toDateString(), 'deskripsi' => 'Listrik', 'nominal' => 1000]);

    // 9.000 - modal 6.000 - pengeluaran 1.000
    expect(Laporan::harian(today()->subDay(), today()))->toHaveCount(2)
        ->last()->toMatchArray(['penjualan' => 9000, 'modal' => 6000, 'pengeluaran' => 1000, 'laba' => 2000]);
    $this->get('/laporan')->assertOk()->assertSee('Rp 2.000')->assertSee('Dedak');
    $this->get('/laporan?dari=2025-02-01&sampai=2025-01-01')->assertSessionHasErrors('sampai');
});

test('mengubah produk tidak menimpa stok yang berubah saat form terbuka', function () {
    $form = $this->produk->only('nama_produk', 'id_kategori', 'satuan', 'harga_beli', 'diskon') + ['harga_jual' => 6000, 'stok_minimum' => 1, 'stok_awal' => 10];
    ($this->jual)(3);

    $this->put('/produk/'.$this->produk->id_produk, $form + ['stok' => 10])->assertSessionHasNoErrors();
    expect($this->produk->fresh())->stok->toBe(7.0)->harga_jual->toEqual(6000);

    $this->put('/produk/'.$this->produk->id_produk, $form + ['stok' => 25])->assertSessionHasNoErrors();
    expect($this->produk->fresh()->stok)->toBe(25.0);
});

test('data yang masih dipakai tidak bisa dihapus', function () {
    ($this->jual)(1);

    $this->delete('/kategori/'.$this->produk->id_kategori)->assertSessionHas('gagal');
    $this->delete('/produk/'.$this->produk->id_produk)->assertSessionHas('gagal');
    expect(Produk::count())->toBe(1);
});

test('tambah, ubah, dan hapus data master', function () {
    $this->post('/kategori', ['nama_kategori' => 'Pakan'])->assertSessionHasErrors('nama_kategori');
    $this->post('/kategori', ['nama_kategori' => 'Obat'])->assertSessionHas('sukses');
    $id = Kategori::max('id_kategori');
    $this->put("/kategori/$id", ['nama_kategori' => 'Obat'])->assertSessionHasNoErrors();
    $this->delete("/kategori/$id")->assertSessionHas('sukses');

    $this->post('/member', ['nama' => 'Budi', 'telepon' => '08'])->assertSessionHas('sukses');
    expect(Member::first())->kode_member->toBe('M'.str_pad(Member::max('id_member'), 5, '0', STR_PAD_LEFT));

    $this->post('/produk', ['nama_produk' => 'Jagung', 'id_kategori' => $this->produk->id_kategori, 'satuan' => 'kg', 'harga_beli' => 1, 'harga_jual' => 2, 'stok' => 0.5, 'stok_minimum' => 0, 'stok_awal' => ''])->assertSessionHasNoErrors();
    $this->post('/pengeluaran', ['tanggal' => today()->toDateString(), 'deskripsi' => 'Listrik', 'nominal' => 5000])->assertSessionHasNoErrors();
    $this->post('/supplier', ['nama' => 'CV', 'telepon' => '08'])->assertSessionHasNoErrors();
    $this->patch('/pengaturan', ['nama_perusahaan' => 'Toko Baru'])->assertSessionHasNoErrors();
    $this->get('/kategori')->assertSee('Toko Baru');
});
