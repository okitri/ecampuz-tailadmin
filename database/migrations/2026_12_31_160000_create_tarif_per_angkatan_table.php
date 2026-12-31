<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel tarif per angkatan milik ePembayaran (menu Pengaturan ->
     * Tarif & Potongan -> Tarif per Angkatan): tarif yang berlaku per
     * angkatan/jenis pembayaran/gelombang/program studi/jalur masuk.
     * Berbeda dengan menu Akademik yang read-only, data tarif ini
     * dikelola langsung di ePembayaran.
     */
    public function up(): void
    {
        Schema::create('tarif_per_angkatan', function (Blueprint $table) {
            $table->id();
            // Mis. "2026-Ganjil".
            $table->string('angkatan', 30);
            $table->string('jenis_pembayaran', 100);
            $table->string('gelombang', 100);
            $table->string('program_studi', 150);
            $table->string('jalur_masuk', 100);
            $table->date('pembayaran_awal');
            $table->date('pembayaran_akhir');
            // Pagi / Sore / Malam.
            $table->string('waktu_kuliah', 20);
            // Nominal tarif dalam Rupiah (tanpa desimal), mis. 1000000.
            $table->unsignedBigInteger('tarif');
            // true bila tarif dapat dicicil sesuai skema cicilan.
            $table->boolean('skema_cicilan')->default(false);
            $table->timestamps();

            $table->index('angkatan');
            $table->index(['jenis_pembayaran', 'program_studi']);
            $table->index('pembayaran_awal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarif_per_angkatan');
    }
};
