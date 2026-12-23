<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('tamu diarahkan ke login dan pendaftaran umum tertutup', function () {
    $this->get('/dashboard')->assertRedirect('/login');
    $this->get('/login')->assertOk();
    $this->get('/register')->assertNotFound();
});

test('login berhasil dengan password benar saja', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
    $this->assertGuest();
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($user);
});

test('semua halaman admin bisa dibuka', function () {
    $this->seed(DatabaseSeeder::class);
    $this->actingAs(User::firstWhere('level', User::ADMIN));

    foreach (['/dashboard', '/penjualan', '/penjualan/create', '/penjualan/1', '/produk', '/produk?menipis=1&cari=nila', '/kategori', '/pembelian', '/pembelian/create', '/supplier', '/pengeluaran', '/laporan', '/member', '/user', '/riwayat', '/pengaturan', '/profile'] as $url) {
        expect($this->get($url)->status())->toBe(200, $url);
    }
});

test('kasir hanya bisa membuka kasir dan riwayat', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/dashboard')->assertRedirect('/penjualan/create');
    $this->get('/penjualan/create')->assertOk()->assertDontSee('Laporan');
    $this->get('/penjualan')->assertOk();
    foreach (['/produk', '/laporan', '/user', '/pembelian', '/riwayat', '/pengaturan'] as $url) {
        $this->get($url)->assertForbidden();
    }
    $this->delete('/penjualan/1')->assertForbidden();
});

test('admin tidak bisa menghapus atau menurunkan akunnya sendiri', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $this->delete("/user/$admin->id")->assertSessionHas('gagal');
    $this->put("/user/$admin->id", ['name' => 'Baru', 'email' => $admin->email, 'level' => 0])->assertSessionHas('sukses');

    expect($admin->fresh())->name->toBe('Baru')->level->toBe(User::ADMIN);
});

test('ganti password di profil butuh password lama', function () {
    $user = User::factory()->create();
    $data = ['name' => $user->name, 'email' => $user->email, 'password' => 'password-baru', 'password_confirmation' => 'password-baru'];
    $this->actingAs($user);

    $this->patch('/profile', $data)->assertSessionHasErrors('current_password');
    $this->patch('/profile', $data + ['current_password' => 'password'])->assertSessionHasNoErrors();
    expect(Hash::check('password-baru', $user->fresh()->password))->toBeTrue();
});
