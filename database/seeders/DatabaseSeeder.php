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
        // Akun per aplikasi — daftar kredensial demo tercatat di README.md.
        User::updateOrCreate(
            ['email' => 'eadmisi@admin.com'],
            [
                'name' => 'Admin eAdmisi',
                'password' => 'ecampuz^_^',
                'app' => 'eadmisi',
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
    }
}
