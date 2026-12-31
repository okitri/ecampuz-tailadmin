<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Login berbasis role — daftar kredensial demo tercatat di README.md.
        User::updateOrCreate(
            ['email' => 'eadmisi@admin.com'],
            [
                'name' => 'Admin eAdmisi',
                'password' => 'ecampuz^_^',
                'app' => 'eadmisi',
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        // Admin Admisi: multi-role (Admin Admisi + Admin SPMI) via menu Ubah Peran.
        User::updateOrCreate(
            ['email' => 'muhargawibowo@gmail.com'],
            [
                'name' => 'Rohmadi Anwar',
                'password' => 'ecampuz^_^',
                'app' => 'eadmisi',
                'role' => User::ROLE_ADMIN_ADMISI,
                'roles' => [User::ROLE_ADMIN_ADMISI, User::ROLE_ADMIN_SPMI],
                'email_verified_at' => now(),
            ]
        );

        // Administrator tenant (paket eCampuz NOVA Plus): showcase katalog penuh.
        User::updateOrCreate(
            ['email' => 'oxxivinci.art@gmail.com'],
            [
                'name' => 'Saktiawan Sinaga',
                'password' => 'ecampuz^_^',
                'app' => 'eadmisi',
                'role' => User::ROLE_ADMINISTRATOR,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'eadmisi@user.com'],
            [
                'name' => 'Saktiawan Sinaga',
                'password' => 'ecampuz^_^',
                'app' => 'eadmisi',
                'role' => 'calon-mahasiswa',
                'email_verified_at' => now(),
            ]
        );

        $this->call(PeriodeSeeder::class);
        $this->call(ProgramStudiSeeder::class);
        $this->call(MahasiswaSeeder::class);
        $this->call(FakultasSeeder::class);
        $this->call(EpembayaranProgramStudiSeeder::class);
        $this->call(JenjangSeeder::class);
        $this->call(TarifPerAngkatanSeeder::class);
    }
}
