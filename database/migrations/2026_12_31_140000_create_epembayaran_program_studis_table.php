<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel program studi replika data eAdmisi untuk modul ePembayaran
     * (menu Akademik -> Program Studi). Berbeda dari tabel `program_studis`
     * milik eAdmisi (CRUD form kompleks), tabel ini hanya menampung hasil
     * tarikan/sinkronisasi untuk kebutuhan pembayaran dan ditampilkan
     * read-only: kode program studi, nama, fakultas, dan status aktif.
     */
    public function up(): void
    {
        Schema::create('epembayaran_program_studis', function (Blueprint $table) {
            $table->id();
            // Kode program studi dari eAdmisi (unik), mis. "37", "8".
            $table->string('kode', 20)->unique();
            $table->string('nama', 150);
            // Nama fakultas induk; boleh kosong bila belum ditetapkan.
            $table->string('fakultas', 150)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('epembayaran_program_studis');
    }
};
