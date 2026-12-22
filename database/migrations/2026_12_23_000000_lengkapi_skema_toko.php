<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->string('satuan', 20)->default('pcs');
            // Desimal karena pakan juga dijual eceran, misalnya 0,5 kg.
            $table->decimal('stok', 12, 2)->default(0);
            $table->decimal('stok_minimum', 12, 2)->default(0);
            $table->unsignedInteger('id_kategori')->change();
            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->restrictOnDelete();
        });

        Schema::table('pembelian', function (Blueprint $table) {
            $table->date('tanggal')->nullable()->index();
            $table->unsignedInteger('id_supplier')->change();
            $table->foreign('id_supplier')->references('id_supplier')->on('supplier')->restrictOnDelete();
        });

        Schema::table('detail_pembelian', function (Blueprint $table) {
            $table->decimal('jumlah', 12, 2)->change();
            $table->unsignedInteger('id_pembelian')->change();
            $table->unsignedInteger('id_produk')->change();
            $table->foreign('id_pembelian')->references('id_pembelian')->on('pembelian')->cascadeOnDelete();
            $table->foreign('id_produk')->references('id_produk')->on('produk')->restrictOnDelete();
        });

        Schema::table('penjualan', function (Blueprint $table) {
            $table->unsignedInteger('id_member')->nullable()->change();
            $table->unsignedBigInteger('id_user')->change();
            $table->index('created_at');
            $table->foreign('id_member')->references('id_member')->on('member')->restrictOnDelete();
            $table->foreign('id_user')->references('id')->on('users')->restrictOnDelete();
        });

        Schema::table('detail_penjualan', function (Blueprint $table) {
            // Harga modal saat barang terjual, supaya laba lama tidak berubah ketika harga beli naik.
            $table->integer('harga_beli')->default(0);
            $table->decimal('jumlah', 12, 2)->change();
            $table->unsignedInteger('id_penjualan')->change();
            $table->unsignedInteger('id_produk')->change();
            $table->foreign('id_penjualan')->references('id_penjualan')->on('penjualan')->cascadeOnDelete();
            $table->foreign('id_produk')->references('id_produk')->on('produk')->restrictOnDelete();
        });

        Schema::table('pengeluaran', function (Blueprint $table) {
            $table->renameColumn('dskripsi', 'deskripsi');
            $table->date('tanggal')->nullable()->index();
        });
        DB::table('pengeluaran')->update(['tanggal' => DB::raw('DATE(created_at)')]);

        if (DB::table('setting')->doesntExist()) {
            DB::table('setting')->insert([
                'nama_perusahaan' => 'Toko Marsinondang',
                'alamat' => '',
                'telepon' => '',
                'tipe_nota' => '',
                'path_logo' => '',
                'path_kartu_member' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Akun lama semuanya level 0; tanpa ini tidak ada yang bisa membuka menu admin.
        if (DB::table('users')->where('level', 1)->doesntExist()) {
            DB::table('users')->where('id', DB::table('users')->min('id'))->update(['level' => 1]);
        }
    }

    public function down(): void
    {
        Schema::table('pengeluaran', function (Blueprint $table) {
            $table->dropIndex(['tanggal']);
            $table->dropColumn('tanggal');
            $table->renameColumn('deskripsi', 'dskripsi');
        });
        Schema::table('detail_penjualan', function (Blueprint $table) {
            $table->dropForeign(['id_penjualan']);
            $table->dropForeign(['id_produk']);
            $table->dropColumn('harga_beli');
        });
        Schema::table('penjualan', function (Blueprint $table) {
            $table->dropForeign(['id_member']);
            $table->dropForeign(['id_user']);
            $table->dropIndex(['created_at']);
        });
        Schema::table('detail_pembelian', function (Blueprint $table) {
            $table->dropForeign(['id_pembelian']);
            $table->dropForeign(['id_produk']);
        });
        Schema::table('pembelian', function (Blueprint $table) {
            $table->dropForeign(['id_supplier']);
            $table->dropIndex(['tanggal']);
            $table->dropColumn('tanggal');
        });
        Schema::table('produk', function (Blueprint $table) {
            $table->dropForeign(['id_kategori']);
            $table->dropColumn(['satuan', 'stok', 'stok_minimum']);
        });
    }
};
