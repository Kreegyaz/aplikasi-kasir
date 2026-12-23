<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat', function (Blueprint $table) {
            $table->id();
            // Nama disalin, bukan foreign key, supaya catatan tetap utuh setelah akunnya dihapus.
            $table->string('nama_user');
            $table->string('aksi', 10);
            $table->string('objek');
            $table->json('perubahan');
            $table->timestamp('created_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat');
    }
};
