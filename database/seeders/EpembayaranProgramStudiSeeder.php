<?php

namespace Database\Seeders;

use App\Models\EpembayaranProgramStudi;
use Illuminate\Database\Seeder;

/**
 * Data sampel Program Studi ePembayaran (menu Akademik -> Program Studi):
 * 4 program studi sesuai data lampiran, termasuk PERIKANAN yang
 * fakultasnya belum ditetapkan. Di aplikasi nyata data ini ditarik
 * dari eAdmisi (read-only di sisi ePembayaran).
 */
class EpembayaranProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['kode' => '37', 'nama' => 'PENDIDIKAN AGAMA ISLAM', 'fakultas' => 'FAKULTAS AGAMA ISLAM', 'is_active' => true],
            ['kode' => '38', 'nama' => 'PERIKANAN', 'fakultas' => null, 'is_active' => true],
            ['kode' => '8', 'nama' => 'TEKNIK INFORMATIKA', 'fakultas' => 'PUSAT', 'is_active' => true],
            ['kode' => '39', 'nama' => 'PARIWISATA', 'fakultas' => 'PUSAT', 'is_active' => true],
        ];

        foreach ($rows as $row) {
            EpembayaranProgramStudi::updateOrCreate(
                ['kode' => $row['kode']],
                $row,
            );
        }
    }
}
