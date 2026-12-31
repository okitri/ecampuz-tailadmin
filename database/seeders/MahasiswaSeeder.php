<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

/**
 * Data sampel Mahasiswa ePembayaran (menu Akademik -> Mahasiswa):
 * 10 baris sesuai struktur data lampiran dengan nama mahasiswa yang
 * realistis, termasuk NIM/no pendaftaran yang
 * masih kosong untuk calon mahasiswa. Di aplikasi nyata data ini
 * ditarik dari eAdmisi (read-only di sisi ePembayaran).
 */
class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'nim' => '268558888', 'no_tes' => '20267777', 'no_pendaftaran' => null,
                'nama' => 'MUHAMMAD RIZKI RAMADHAN', 'status' => 'aktif', 'periode' => 'Ganjil 2026',
                'program_studi' => 'PENDIDIKAN AGAMA ISLAM', 'jenjang' => 'S1', 'fakultas' => 'FAKULTAS AGAMA ISLAM',
                'gelombang' => 'Gelombang - I', 'jalur' => 'Reguler', 'waktu_kuliah' => 'Pagi', 'ukt' => 'UKT 1',
            ],
            [
                'nim' => null, 'no_tes' => '2688833', 'no_pendaftaran' => null,
                'nama' => 'DEWI LESTARI', 'status' => 'calon', 'periode' => 'Ganjil 2026',
                'program_studi' => null, 'jenjang' => null, 'fakultas' => null,
                'gelombang' => 'Gelombang - I', 'jalur' => 'Reguler', 'waktu_kuliah' => 'Pagi', 'ukt' => 'UKT 1',
            ],
            [
                'nim' => '2627772', 'no_tes' => '2618881', 'no_pendaftaran' => null,
                'nama' => 'NURUL HIDAYAH', 'status' => 'calon', 'periode' => 'Genap 2026',
                'program_studi' => 'PENDIDIKAN AGAMA ISLAM', 'jenjang' => 'S1', 'fakultas' => 'FAKULTAS AGAMA ISLAM',
                'gelombang' => 'Gelombang - I', 'jalur' => 'Reguler', 'waktu_kuliah' => 'Pagi', 'ukt' => 'UKT 1',
            ],
            [
                'nim' => 'QA9990001', 'no_tes' => '2026P10003', 'no_pendaftaran' => null,
                'nama' => 'BIMO ADITYA PRATAMA', 'status' => 'aktif', 'periode' => 'Genap 2026',
                'program_studi' => 'TEKNIK INFORMATIKA', 'jenjang' => 'S1', 'fakultas' => 'PUSAT',
                'gelombang' => 'Gelombang - I', 'jalur' => 'Reguler', 'waktu_kuliah' => 'Pagi', 'ukt' => 'UKT 1',
            ],
            [
                'nim' => null, 'no_tes' => '26170002', 'no_pendaftaran' => '26170002',
                'nama' => 'NADYA PUTRI ANANDA', 'status' => 'calon', 'periode' => 'Ganjil 2026',
                'program_studi' => 'TEKNIK INFORMATIKA', 'jenjang' => 'S1', 'fakultas' => 'PUSAT',
                'gelombang' => '2026 Gelombang - 1', 'jalur' => 'Reg26ganjil', 'waktu_kuliah' => 'Pagi', 'ukt' => 'UKT 1',
            ],
            [
                'nim' => null, 'no_tes' => '26170006', 'no_pendaftaran' => '26170006',
                'nama' => 'RAISA AMALIA', 'status' => 'calon', 'periode' => 'Ganjil 2026',
                'program_studi' => 'TEKNIK INFORMATIKA', 'jenjang' => 'S1', 'fakultas' => 'PUSAT',
                'gelombang' => '2026 Gelombang - 1', 'jalur' => 'Reg26ganjil', 'waktu_kuliah' => 'Pagi', 'ukt' => 'UKT 1',
            ],
            [
                'nim' => null, 'no_tes' => '26170018', 'no_pendaftaran' => '26170018',
                'nama' => 'INDAH PERMATA SARI', 'status' => 'calon', 'periode' => 'Ganjil 2026',
                'program_studi' => 'TEKNIK INFORMATIKA', 'jenjang' => 'S1', 'fakultas' => 'PUSAT',
                'gelombang' => '2026 Gelombang - 1', 'jalur' => 'Reg26ganjil', 'waktu_kuliah' => 'Pagi', 'ukt' => 'UKT 1',
            ],
            [
                'nim' => null, 'no_tes' => '26170020', 'no_pendaftaran' => '26170020',
                'nama' => 'AZZAHRA PUTRI', 'status' => 'calon', 'periode' => 'Ganjil 2026',
                'program_studi' => 'TEKNIK INFORMATIKA', 'jenjang' => 'S1', 'fakultas' => 'PUSAT',
                'gelombang' => '2026 Gelombang - 1', 'jalur' => 'Reg26ganjil', 'waktu_kuliah' => 'Pagi', 'ukt' => 'UKT 1',
            ],
            [
                'nim' => null, 'no_tes' => '26170026', 'no_pendaftaran' => '26170026',
                'nama' => 'FAUZAN AKBAR', 'status' => 'calon', 'periode' => 'Ganjil 2026',
                'program_studi' => 'TEKNIK INFORMATIKA', 'jenjang' => 'S1', 'fakultas' => 'PUSAT',
                'gelombang' => '2026 Gelombang - 1', 'jalur' => 'Reg26ganjil', 'waktu_kuliah' => 'Pagi', 'ukt' => 'UKT 1',
            ],
            [
                'nim' => null, 'no_tes' => '26170062', 'no_pendaftaran' => '26170062',
                'nama' => 'YUSUF HAKIM NUGROHO', 'status' => 'calon', 'periode' => 'Ganjil 2026',
                'program_studi' => 'TEKNIK INFORMATIKA', 'jenjang' => 'S1', 'fakultas' => 'PUSAT',
                'gelombang' => '2026 Gelombang - 1', 'jalur' => 'Reg26ganjil', 'waktu_kuliah' => 'Pagi', 'ukt' => 'UKT 1',
            ],
        ];

        foreach ($rows as $row) {
            Mahasiswa::updateOrCreate(
                ['no_tes' => $row['no_tes']],
                $row,
            );
        }
    }
}
