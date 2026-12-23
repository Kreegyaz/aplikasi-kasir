<?php

use App\Models\Kategori;
use App\Models\Penjualan;
use App\Models\Riwayat;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create(['name' => 'Bapak']);
    $this->actingAs($this->admin);
    $this->produk = Kategori::create(['nama_kategori' => 'Pakan'])->produk()->create([
        'nama_produk' => 'Dedak', 'satuan' => 'kg', 'harga_beli' => 3000, 'harga_jual' => 5000, 'diskon' => 0, 'stok' => 10,
    ]);
    Riwayat::query()->delete();
    $this->form = ['nama_produk' => 'Dedak', 'id_kategori' => $this->produk->id_kategori, 'satuan' => 'kg', 'harga_beli' => 3000, 'harga_jual' => 5000, 'diskon' => 0, 'stok' => 10, 'stok_awal' => 10, 'stok_minimum' => 0];
});

test('perubahan harga dan stok mencatat nilai lama, nilai baru, dan pelakunya', function () {
    $this->put('/produk/'.$this->produk->id_produk, $this->form)->assertSessionHasNoErrors();
    expect(Riwayat::count())->toBe(0);

    $this->put('/produk/'.$this->produk->id_produk, ['harga_jual' => 6000, 'stok' => 7.5] + $this->form)->assertSessionHasNoErrors();
    expect(Riwayat::sole())->nama_user->toBe('Bapak')->aksi->toBe('ubah')->objek->toBe('Produk Dedak')
        ->perubahan->toEqual(['Harga jual' => ['Rp 5.000', 'Rp 6.000'], 'Stok' => ['10', '7,5']]);
    $this->get('/riwayat?cari=dedak&tanggal='.today()->toDateString())->assertOk()->assertSee('Rp 5.000')->assertSee('Rp 6.000');
    $this->get('/riwayat?cari=lain')->assertOk()->assertDontSee('Rp 6.000');
});

test('penjualan tidak memenuhi riwayat, tetapi pembatalannya tercatat lengkap', function () {
    $this->post('/penjualan', ['diterima' => 10000, 'items' => [['id_produk' => $this->produk->id_produk, 'jumlah' => 1.5]]])->assertSessionHasNoErrors();
    expect(Riwayat::count())->toBe(0);

    $id = Penjualan::max('id_penjualan');
    $this->delete("/penjualan/$id")->assertSessionHas('sukses');
    expect(Riwayat::sole())->aksi->toBe('batal')->objek->toBe("Penjualan #$id")
        ->perubahan->toMatchArray(['Barang' => ['Dedak 1,5 kg (Rp 7.500)', null], 'Total' => ['Rp 7.500', null]]);
});

test('password tidak pernah ditulis ke riwayat', function () {
    $data = ['name' => 'Kasir', 'email' => 'kasir@toko.test', 'level' => 0, 'password' => 'rahasia-lama'];
    $this->post('/user', $data)->assertSessionHasNoErrors();
    $user = User::firstWhere('email', 'kasir@toko.test');
    $this->put("/user/$user->id", ['password' => 'rahasia-baru'] + $data)->assertSessionHasNoErrors();

    expect(Riwayat::latest('id')->first()->perubahan)->toEqual(['Password' => [null, 'diganti']]);
    expect(Riwayat::all()->toJson())->not->toContain('rahasia')->not->toContain('$2y$');
});

test('riwayat tetap ada setelah data dan akunnya dihapus', function () {
    $this->delete('/kategori/'.$this->produk->id_kategori)->assertSessionHas('gagal');
    expect(Riwayat::count())->toBe(0);

    $this->delete('/produk/'.$this->produk->id_produk)->assertSessionHas('sukses');
    $this->actingAs(User::factory()->admin()->create(['name' => 'Anak']))->delete('/user/'.$this->admin->id)->assertSessionHas('sukses');

    $this->get('/riwayat')->assertOk()->assertSee('Produk Dedak')->assertSee('Bapak');
});
