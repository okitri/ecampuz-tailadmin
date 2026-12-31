<?php

namespace Database\Seeders;

use App\Models\Jenjang;
use Illuminate\Database\Seeder;

/**
 * Data sampel Jenjang ePembayaran (menu Akademik -> Jenjang):
 * 10 jenjang sesuai data lampiran, termasuk NON-AKAD dan Sp-1.
 * Di aplikasi nyata data ini ditarik dari eAdmisi (read-only di
 * sisi ePembayaran).
 */
class JenjangSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['kode' => 'D3', 'nama' => 'Diploma 3'],
            ['kode' => 'D4', 'nama' => 'Diploma 4'],
            ['kode' => 'S1', 'nama' => 'strata1'],
            ['kode' => 'S2', 'nama' => 'strata2'],
            ['kode' => 'S3', 'nama' => 'strata3'],
            ['kode' => 'D2', 'nama' => 'Diploma2'],
            ['kode' => 'D1', 'nama' => 'Diploma 1'],
            ['kode' => 'NON-AKAD', 'nama' => 'NON-AKADEMIK'],
            ['kode' => 'PR', 'nama' => 'Profesi'],
            ['kode' => 'Sp-1', 'nama' => 'Spesialis'],
        ];

        foreach ($rows as $row) {
            Jenjang::updateOrCreate(
                ['kode' => $row['kode']],
                $row,
            );
        }
    }
}
