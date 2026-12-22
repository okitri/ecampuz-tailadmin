<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sesuaikan tabel program_studis dengan field form tambah Program Studi:
     * Kode & Label (label NIM, label no. pendaftaran), Identitas (jurusan
     * menggantikan fakultas), Status & Pengaturan (program, kelompok,
     * passing grade).
     */
    public function up(): void
    {
        Schema::table('program_studis', function (Blueprint $table) {
            $table->renameColumn('fakultas', 'jurusan');
        });

        Schema::table('program_studis', function (Blueprint $table) {
            // Label untuk generating NIM (wajib di form untuk data baru).
            $table->string('label_nim', 20)->nullable()->after('kode');
            // Label nomor pendaftaran (opsional).
            $table->string('label_no_pendaftaran', 20)->nullable()->after('label_nim');
            $table->string('program', 30)->default('Reguler')->after('jenjang');
            $table->string('kelompok', 20)->default('Eksakta')->after('program');
            // Batas nilai lulus CBT; null/0 berarti fallback ke jalur.
            $table->unsignedTinyInteger('passing_grade')->nullable()->after('kelompok');
        });

        // Baris lama belum punya label NIM: isi sementara dari kode prodi.
        DB::table('program_studis')
            ->whereNull('label_nim')
            ->update(['label_nim' => DB::raw("upper(kode)")]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('program_studis', function (Blueprint $table) {
            $table->dropColumn([
                'label_nim',
                'label_no_pendaftaran',
                'program',
                'kelompok',
                'passing_grade',
            ]);
        });

        Schema::table('program_studis', function (Blueprint $table) {
            $table->renameColumn('jurusan', 'fakultas');
        });
    }
};
