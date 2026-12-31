<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel mahasiswa replika data eAdmisi untuk modul ePembayaran
     * (menu Akademik -> Mahasiswa). Data di halaman itu read-only:
     * sumber kebenaran data mahasiswa tetap eAdmisi, tabel ini hanya
     * menampung hasil tarikan/sinkronisasi untuk kebutuhan pembayaran.
     */
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            // NIM dan nomor pendaftaran boleh kosong untuk calon mahasiswa
            // yang belum memiliki NIM / belum menyelesaikan pendaftaran.
            $table->string('nim', 20)->nullable();
            $table->string('no_tes', 30)->nullable();
            $table->string('no_pendaftaran', 30)->nullable();
            $table->string('nama', 150);
            // Status dari eAdmisi: "aktif" (sudah mahasiswa) atau "calon" (calon mahasiswa).
            $table->string('status', 10);
            // Label periode pendaftaran, mis. "Ganjil 2026" / "Genap 2026".
            $table->string('periode', 30);
            $table->string('program_studi', 150)->nullable();
            $table->string('jenjang', 5)->nullable();
            $table->string('fakultas', 150)->nullable();
            $table->string('gelombang', 100);
            $table->string('jalur', 100);
            $table->string('waktu_kuliah', 20);
            $table->string('ukt', 100);
            $table->timestamps();

            $table->index('status');
            $table->index('periode');
            $table->index('nim');
            $table->index('no_tes');
            $table->index('no_pendaftaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
