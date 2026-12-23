<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Member;
use App\Models\Pengeluaran;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data contoh untuk mencoba aplikasi. Jangan dijalankan di database toko. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Produk::exists()) {
            $this->command->error('Database sudah berisi produk, data contoh tidak ditambahkan.');

            return;
        }

        $admin = User::factory()->admin()->create(['name' => 'Admin Contoh', 'email' => 'admin@example.com']);
        User::factory()->create(['name' => 'Kasir Contoh', 'email' => 'kasir@example.com']);

        $katalog = [
            'Pakan Ayam' => [['Pakan Ayam Broiler 511', 'Charoen', 'sak', 415000, 440000, 32, 10], ['Pakan Ayam Petelur', 'Japfa', 'sak', 370000, 395000, 6, 10], ['Jagung Giling', null, 'kg', 6200, 7500, 180.5, 50]],
            'Pakan Ikan' => [['Pelet Ikan Lele 781-2', 'Hi-Pro-Vite', 'kg', 11500, 13500, 90, 30], ['Pelet Ikan Nila', 'Hi-Pro-Vite', 'kg', 11000, 13000, 0, 30]],
            'Pakan Babi' => [['Konsentrat Babi 152', 'Charoen', 'sak', 480000, 510000, 14, 5], ['Dedak Halus', null, 'kg', 3500, 4500, 240, 60]],
            'Obat & Vitamin' => [['Vita Chick 5 g', 'Medion', 'pcs', 2200, 3000, 75, 20], ['Vaksin ND Lasota', 'Medion', 'botol', 24000, 30000, 4, 5]],
        ];
        foreach ($katalog as $nama => $daftar) {
            $kategori = Kategori::create(['nama_kategori' => $nama]);
            foreach ($daftar as [$produk, $merk, $satuan, $beli, $jual, $stok, $minimum]) {
                $kategori->produk()->create([
                    'nama_produk' => $produk, 'merk' => $merk, 'satuan' => $satuan,
                    'harga_beli' => $beli, 'harga_jual' => $jual, 'stok' => $stok, 'stok_minimum' => $minimum,
                ]);
            }
        }

        Supplier::create(['nama' => 'CV Pakan Jaya', 'telepon' => '081200000001', 'alamat' => 'Jl. Contoh No. 1']);
        $member = Member::create(['kode_member' => 'M00001', 'nama' => 'Pelanggan Contoh', 'telepon' => '081200000002']);

        $produk = Produk::where('stok', '>', 0)->get();
        foreach (range(13, 0) as $hari) {
            foreach (range(1, 2 + $hari % 3) as $n) {
                $p = $produk[($hari * 3 + $n) % $produk->count()];
                $jumlah = $p->satuan === 'sak' ? $n : $n * 5;
                $total = $p->harga_jual * $jumlah;
                $penjualan = new Penjualan([
                    'id_member' => $n === 1 ? $member->id_member : null, 'id_user' => $admin->id, 'total_item' => 1,
                    'total_harga' => $total, 'bayar' => $total, 'diterima' => $total,
                ]);
                $penjualan->created_at = today()->subDays($hari)->addHours(8 + $n);
                $penjualan->save();
                $penjualan->detail()->create([
                    'id_produk' => $p->id_produk, 'harga_beli' => $p->harga_beli, 'harga_jual' => $p->harga_jual,
                    'jumlah' => $jumlah, 'subtotal' => $total,
                ]);
            }
        }
        Pengeluaran::create(['tanggal' => today()->toDateString(), 'deskripsi' => 'Token listrik toko', 'nominal' => 100000]);
    }
}
