<?php

namespace Database\Seeders;

use App\Models\Periode;
use Illuminate\Database\Seeder;

class PeriodeSeeder extends Seeder
{
    /**
     * Seed 100 data periode akademik untuk menguji infinite scroll (10 data
     * per batch): 1977/1978–2025/2026 (Ganjil & Genap) = 98 data, ditambah
     * 1976/1977 Ganjil dan 2026/2027 Ganjil yang sudah dibuka pendaftarannya.
     * Semester Genap 2026/2027 dibuat menyusul saat semester tersebut dimulai.
     * Periode aktif sesuai desain: 2025/2026 Genap.
     */
    public function run(): void
    {
        foreach (range(1977, 2025) as $startYear) {
            $tahunAkademik = "{$startYear}/".($startYear + 1);

            foreach (Periode::SEMESTERS as $semester) {
                Periode::updateOrCreate(
                    [
                        'tahun_akademik' => $tahunAkademik,
                        'semester' => $semester,
                    ],
                    ['is_active' => false]
                );
            }
        }

        Periode::updateOrCreate(
            ['tahun_akademik' => '1976/1977', 'semester' => 'Ganjil'],
            ['is_active' => false]
        );

        Periode::updateOrCreate(
            ['tahun_akademik' => '2026/2027', 'semester' => 'Ganjil'],
            ['is_active' => false]
        );

        Periode::query()->update(['is_active' => false]);

        Periode::query()
            ->where('tahun_akademik', '2025/2026')
            ->where('semester', 'Genap')
            ->update(['is_active' => true]);
    }
}
