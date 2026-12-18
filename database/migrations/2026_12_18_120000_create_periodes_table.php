<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('periodes', function (Blueprint $table) {
            $table->id();
            // Tahun akademik, mis. "2025/2026".
            $table->string('tahun_akademik', 9);
            // Periode semester: "Ganjil" atau "Genap".
            $table->string('semester', 10);
            // Maksimal satu periode aktif dalam satu waktu (dijaga di model/controller).
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->unique(['tahun_akademik', 'semester']);
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periodes');
    }
};
