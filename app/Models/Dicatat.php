<?php

namespace App\Models;

use Illuminate\Support\Str;

/**
 * Mencatat tambah, ubah, dan hapus ke Riwayat.
 * Stok yang berubah karena penjualan atau pembelian tidak lewat sini; notanya sendiri sudah menjadi catatan.
 */
trait Dicatat
{
    private const LABEL_RIWAYAT = [
        'nama_produk' => 'Nama', 'nama_kategori' => 'Nama', 'nama_perusahaan' => 'Nama toko', 'nama' => 'Nama', 'name' => 'Nama',
        'id_kategori' => 'Kategori', 'merk' => 'Merek', 'satuan' => 'Satuan', 'harga_beli' => 'Harga beli', 'harga_jual' => 'Harga jual',
        'diskon' => 'Diskon', 'stok' => 'Stok', 'stok_minimum' => 'Peringatan stok', 'telepon' => 'Telepon', 'alamat' => 'Alamat',
        'tanggal' => 'Tanggal', 'deskripsi' => 'Deskripsi', 'nominal' => 'Nominal', 'email' => 'Email', 'level' => 'Peran', 'password' => 'Password',
    ];

    protected static function bootDicatat(): void
    {
        static::created(fn (self $m) => $m->catatRiwayat('tambah', [], $m->getAttributes()));
        static::updated(fn (self $m) => $m->catatRiwayat('ubah', $m->getRawOriginal(), $m->getChanges()));
        static::deleted(fn (self $m) => $m->catatRiwayat('hapus', $m->getRawOriginal(), []));
    }

    private function catatRiwayat(string $aksi, array $lama, array $baru): void
    {
        $perubahan = [];
        foreach (array_intersect_key(self::LABEL_RIWAYAT, $aksi === 'hapus' ? $lama : $baru) as $kolom => $label) {
            $nilai = $kolom === 'password'
                ? [null, $aksi === 'ubah' ? 'diganti' : null]
                : [$this->nilaiRiwayat($kolom, $lama[$kolom] ?? null), $this->nilaiRiwayat($kolom, $baru[$kolom] ?? null)];
            if ($nilai !== [null, null]) {
                $perubahan[$label] = $nilai;
            }
        }

        // Misalnya hanya token "Ingat saya" yang berubah.
        if ($perubahan) {
            $nama = $lama['nama_produk'] ?? $lama['nama_kategori'] ?? $lama['nama'] ?? $lama['name'] ?? $lama['deskripsi'] ?? null;
            $nama ??= $this->nama_produk ?? $this->nama_kategori ?? $this->nama ?? $this->name ?? $this->deskripsi;
            Riwayat::catat($aksi, trim(self::JENIS.' '.Str::limit((string) $nama, 100)), $perubahan);
        }
    }

    private function nilaiRiwayat(string $kolom, mixed $nilai): ?string
    {
        if ($nilai === null || $nilai === '') {
            return null;
        }

        return match ($kolom) {
            'harga_beli', 'harga_jual', 'nominal' => format_rupiah($nilai),
            'stok', 'stok_minimum' => format_jumlah($nilai),
            'diskon' => (int) $nilai.'%',
            'tanggal' => tanggal_indonesia($nilai),
            'level' => (int) $nilai === User::ADMIN ? 'Admin' : 'Kasir',
            'id_kategori' => Kategori::find($nilai)?->nama_kategori,
            default => (string) $nilai,
        };
    }
}
