<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    /**
     * Seed data sampel Program Studi (36 data) untuk menguji tabel infinite
     * scroll 10 data per batch.
     */
    public function run(): void
    {
        $rows = [
            ['kode' => '1101', 'nama' => 'Teknik Informatika', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Teknik', 'is_active' => true],
            ['kode' => '1102', 'nama' => 'Sistem Informasi', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Teknik', 'is_active' => true],
            ['kode' => '1103', 'nama' => 'Teknik Elektro', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Teknik', 'is_active' => true],
            ['kode' => '1104', 'nama' => 'Teknik Sipil', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Teknik', 'is_active' => true],
            ['kode' => '1105', 'nama' => 'Teknik Mesin', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Teknik', 'is_active' => true],
            ['kode' => '1106', 'nama' => 'Arsitektur', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Teknik', 'is_active' => true],
            ['kode' => '1107', 'nama' => 'Teknologi Informasi', 'jenjang' => 'D3', 'jurusan' => 'Jurusan Teknik', 'is_active' => true],
            ['kode' => '1108', 'nama' => 'Teknik Komputer', 'jenjang' => 'D3', 'jurusan' => 'Jurusan Teknik', 'is_active' => false],
            ['kode' => '1201', 'nama' => 'Manajemen', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Ekonomi dan Bisnis', 'is_active' => true],
            ['kode' => '1202', 'nama' => 'Akuntansi', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Ekonomi dan Bisnis', 'is_active' => true],
            ['kode' => '1203', 'nama' => 'Bisnis Digital', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Ekonomi dan Bisnis', 'is_active' => true],
            ['kode' => '1204', 'nama' => 'Ekonomi Syariah', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Ekonomi dan Bisnis', 'is_active' => true],
            ['kode' => '1205', 'nama' => 'Perbankan Syariah', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Ekonomi dan Bisnis', 'is_active' => false],
            ['kode' => '1206', 'nama' => 'Administrasi Perkantoran', 'jenjang' => 'D3', 'jurusan' => 'Jurusan Ekonomi dan Bisnis', 'is_active' => true],
            ['kode' => '1207', 'nama' => 'Magister Manajemen', 'jenjang' => 'S2', 'jurusan' => 'Jurusan Ekonomi dan Bisnis', 'is_active' => true],
            ['kode' => '1301', 'nama' => 'Ilmu Hukum', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Hukum', 'is_active' => true],
            ['kode' => '1302', 'nama' => 'Magister Hukum', 'jenjang' => 'S2', 'jurusan' => 'Jurusan Hukum', 'is_active' => true],
            ['kode' => '1401', 'nama' => 'Pendidikan Guru Sekolah Dasar', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Keguruan dan Ilmu Pendidikan', 'is_active' => true],
            ['kode' => '1402', 'nama' => 'Pendidikan Matematika', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Keguruan dan Ilmu Pendidikan', 'is_active' => true],
            ['kode' => '1403', 'nama' => 'Pendidikan Bahasa Inggris', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Keguruan dan Ilmu Pendidikan', 'is_active' => true],
            ['kode' => '1404', 'nama' => 'Pendidikan Guru Anak Usia Dini', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Keguruan dan Ilmu Pendidikan', 'is_active' => false],
            ['kode' => '1405', 'nama' => 'Magister Pendidikan', 'jenjang' => 'S2', 'jurusan' => 'Jurusan Keguruan dan Ilmu Pendidikan', 'is_active' => true],
            ['kode' => '1501', 'nama' => 'Kedokteran', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Kedokteran', 'is_active' => true],
            ['kode' => '1502', 'nama' => 'Keperawatan', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Kedokteran', 'is_active' => true],
            ['kode' => '1503', 'nama' => 'Farmasi', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Kedokteran', 'is_active' => true],
            ['kode' => '1504', 'nama' => 'Kebidanan', 'jenjang' => 'D3', 'jurusan' => 'Jurusan Kedokteran', 'is_active' => true],
            ['kode' => '1601', 'nama' => 'Psikologi', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Psikologi', 'is_active' => true],
            ['kode' => '1602', 'nama' => 'Magister Psikologi', 'jenjang' => 'S2', 'jurusan' => 'Jurusan Psikologi', 'is_active' => false],
            ['kode' => '1701', 'nama' => 'Ilmu Komunikasi', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Ilmu Sosial dan Politik', 'is_active' => true],
            ['kode' => '1702', 'nama' => 'Administrasi Publik', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Ilmu Sosial dan Politik', 'is_active' => true],
            ['kode' => '1703', 'nama' => 'Hubungan Internasional', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Ilmu Sosial dan Politik', 'is_active' => true],
            ['kode' => '1704', 'nama' => 'Magister Administrasi Publik', 'jenjang' => 'S2', 'jurusan' => 'Jurusan Ilmu Sosial dan Politik', 'is_active' => true],
            ['kode' => '1801', 'nama' => 'Desain Komunikasi Visual', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Seni dan Desain', 'is_active' => true],
            ['kode' => '1802', 'nama' => 'Sastra Inggris', 'jenjang' => 'S1', 'jurusan' => 'Jurusan Seni dan Desain', 'is_active' => true],
            ['kode' => '1901', 'nama' => 'Magister Teknik Informatika', 'jenjang' => 'S2', 'jurusan' => 'Jurusan Teknik', 'is_active' => true],
            ['kode' => '1902', 'nama' => 'Doktor Ilmu Manajemen', 'jenjang' => 'S3', 'jurusan' => 'Jurusan Ekonomi dan Bisnis', 'is_active' => false],
        ];

        foreach ($rows as $row) {
            // Label NIM sampel: inisial kata nama prodi, mis. Teknik Informatika -> TI.
            $labelNim = collect(explode(' ', $row['nama']))
                ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
                ->take(3)
                ->implode('');

            ProgramStudi::updateOrCreate(
                ['kode' => $row['kode']],
                [
                    ...$row,
                    'label_nim' => $labelNim !== '' ? $labelNim : strtoupper($row['kode']),
                    'label_no_pendaftaran' => null,
                    'program' => 'Reguler',
                    // Sampel: klaster 11xx (Teknik) & 15xx (Kesehatan) = Eksakta.
                    'kelompok' => str_starts_with($row['kode'], '11') || str_starts_with($row['kode'], '15')
                        ? 'Eksakta'
                        : 'Non Eksakta',
                    'passing_grade' => null,
                ]
            );
        }
    }
}
