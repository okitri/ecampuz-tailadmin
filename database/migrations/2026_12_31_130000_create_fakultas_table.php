<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel fakultas replika data eAdmisi untuk modul ePembayaran
     * (menu Akademik -> Fakultas). Data di halaman itu read-only:
     * sumber kebenaran data fakultas tetap eAdmisi, tabel ini hanya
     * menampung hasil tarikan/sinkronisasi untuk kebutuhan pembayaran.
     */
    public function up(): void
    {
        Schema::create('fakultas', function (Blueprint $table) {
            $table->id();
            // Kode fakultas dari eAdmisi (unik), mis. "1" untuk PUSAT.
            $table->string('kode', 20)->unique();
            $table->string('nama', 150);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fakultas');
    }
};
