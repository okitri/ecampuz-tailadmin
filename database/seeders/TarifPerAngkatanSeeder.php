<?php

namespace Database\Seeders;

use App\Models\TarifPerAngkatan;
use Illuminate\Database\Seeder;

/**
 * Data sampel Tarif per Angkatan ePembayaran: 10 baris pertama sesuai
 * lampiran (total data pada sistem sumber 2.437 baris), semuanya
 * angkatan 2026-Ganjil, jenis Mhs aktif 6, PARIWISATA-S1, tarif
 * Rp. 1.000.000 tanpa cicilan, dibedakan oleh jalur masuknya.
 */
class TarifPerAngkatanSeeder extends Seeder
{
    public function run(): void
    {
        $jalurs = [
            'Reguler_2026Ganjil',
            'Reg_2026Genap',
            'Reguler',
            'Reg_20262',
            'S1-Mandiri',
            'Reg Testing 26Ganjil',
            'Jalur Tes Duplicat',
            'Reguler Ganjil',
            'Reguler 20251',
            'Reg26ganjil',
        ];

        foreach ($jalurs as $jalur) {
            TarifPerAngkatan::updateOrCreate(
                [
                    'angkatan' => '2026-Ganjil',
                    'jenis_pembayaran' => 'Mhs aktif 6',
                    'program_studi' => 'PARIWISATA-S1',
                    'jalur_masuk' => $jalur,
                ],
                [
                    'angkatan' => '2026-Ganjil',
                    'jenis_pembayaran' => 'Mhs aktif 6',
                    'gelombang' => '2026 Gelombang-1',
                    'program_studi' => 'PARIWISATA-S1',
                    'jalur_masuk' => $jalur,
                    'pembayaran_awal' => '2026-12-16',
                    'pembayaran_akhir' => '2026-12-16',
                    'waktu_kuliah' => 'Pagi',
                    'tarif' => 1000000,
                    'skema_cicilan' => false,
                ],
            );
        }
    }
}
