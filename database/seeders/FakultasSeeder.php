<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use Illuminate\Database\Seeder;

/**
 * Data sampel Fakultas ePembayaran (menu Akademik -> Fakultas):
 * 2 fakultas sesuai data lampiran. Di aplikasi nyata data ini
 * ditarik dari eAdmisi (read-only di sisi ePembayaran) dan kode
 * "11" (FAKULTAS AGAMA ISLAM) adalah nilai yang sama dengan yang
 * tampil pada data Mahasiswa/Program Studi.
 */
class FakultasSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['kode' => '1', 'nama' => 'PUSAT'],
            ['kode' => '11', 'nama' => 'FAKULTAS AGAMA ISLAM'],
        ];

        foreach ($rows as $row) {
            Fakultas::updateOrCreate(
                ['kode' => $row['kode']],
                $row,
            );
        }
    }
}
