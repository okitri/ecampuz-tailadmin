<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel jenjang replika data eAdmisi untuk modul ePembayaran
     * (menu Akademik -> Jenjang). Data di halaman itu read-only:
     * sumber kebenaran data jenjang tetap eAdmisi, tabel ini hanya
     * menampung hasil tarikan/sinkronisasi untuk kebutuhan pembayaran.
     */
    public function up(): void
    {
        Schema::create('jenjang', function (Blueprint $table) {
            $table->id();
            // Kode jenjang dari eAdmisi (unik), mis. "D3", "S1", "NON-AKAD".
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
        Schema::dropIfExists('jenjang');
    }
};
