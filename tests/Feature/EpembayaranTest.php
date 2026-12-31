<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->administrator = User::where('email', 'oxxivinci.art@gmail.com')->firstOrFail();
    $this->multi = User::where('email', 'muhargawibowo@gmail.com')->firstOrFail();
    $this->admin = User::factory()->create(['email' => 'test-admin@test.local', 'role' => User::ROLE_ADMIN]);
    $this->calon = User::factory()->create(['email' => 'test-calon@test.local', 'role' => User::ROLE_CALON]);
});

test('administrator dan admin admisi dapat membuka dashboard ePembayaran', function () {
    foreach ([$this->administrator, $this->multi] as $user) {
        $this->actingAs($user)
            ->get('/epembayaran/dashboard')
            ->assertOk()
            ->assertSee(__('epembayaran.stats.income'))
            ->assertSee(__('epembayaran.stats.verified'))
            ->assertSee(__('epembayaran.stats.arrears'))
            ->assertSee(__('epembayaran.daily.title'))
            ->assertSee(__('epembayaran.distribution.title'))
            ->assertSee(__('epembayaran.latest.title'))
            ->assertSee('data-dashboard-chart="epembayaran-daily"', false)
            ->assertSee('data-dashboard-chart="epembayaran-distribution"', false);
    }
});

test('dashboard ePembayaran tertutup untuk calon, guest, dan admin lama', function () {
    $this->get('/epembayaran/dashboard')->assertRedirect(route('signin'));
    $this->actingAs($this->calon)->get('/epembayaran/dashboard')->assertForbidden();
    // Role `admin` lama hanya berakses eAdmisi.
    $this->actingAs($this->admin)->get('/epembayaran/dashboard')->assertForbidden();
});

test('admin admisi kini memiliki akses modul epembayaran', function () {
    expect($this->multi->activeRole())->toBe(User::ROLE_ADMIN_ADMISI)
        ->and($this->multi->hasModuleAccess('epembayaran'))->toBeTrue()
        ->and($this->multi->moduleCountForShowcase())->toBe(2);
});

test('sidebar ePembayaran menampilkan struktur menu lengkap', function () {
    $this->actingAs($this->administrator)
        ->get('/epembayaran/dashboard')
        ->assertOk()
        ->assertSee(__('sidebar.items.beranda'))
        ->assertSee(__('sidebar.groups.dataMaster'))
        ->assertSee(__('sidebar.items.akademik'))
        ->assertSee(__('sidebar.items.mahasiswa'))
        ->assertSee(__('sidebar.items.penerimaan'))
        ->assertSee(__('sidebar.items.gelombang'))
        ->assertSee(__('sidebar.items.referensiKeuangan'))
        ->assertSee(__('sidebar.items.ukt'))
        ->assertSee(__('sidebar.groups.transaction'))
        ->assertSee(__('sidebar.items.tagihan'))
        ->assertSee(__('sidebar.items.pengaturanTagihan'))
        ->assertSee(__('sidebar.items.pembayaranManual'))
        ->assertSee(__('sidebar.items.verifikasiPembayaran'))
        ->assertSee(__('sidebar.items.tokenPendaftaran'))
        ->assertSee(__('sidebar.items.integrasiBank'))
        ->assertSee(__('sidebar.items.tagihanP2h'))
        ->assertSee(__('sidebar.items.inquiryH2h'))
        ->assertSee(__('sidebar.groups.settings'))
        ->assertSee(__('sidebar.items.tarifPotongan'))
        ->assertSee(__('sidebar.items.tarifPerAngkatan'))
        ->assertSee(__('sidebar.items.periodePembayaran'))
        ->assertSee(__('sidebar.items.manajemenPengguna'))
        ->assertSee(__('sidebar.items.grupPengguna'));
});

test('showcase menautkan ePembayaran untuk administrator dan admin admisi', function () {
    $this->actingAs($this->administrator)
        ->get('/apps')
        ->assertOk()
        ->assertSee(__('apps.epembayaran.name'))
        ->assertSee('/epembayaran/dashboard', false);

    $this->actingAs($this->multi)
        ->get('/apps')
        ->assertOk()
        ->assertSee(__('apps.epembayaran.name'))
        ->assertSee('/epembayaran/dashboard', false);
});

test('brand sidebar dan switcher ePembayaran menampilkan ePembayaran bukan eAdmisi', function () {
    $this->actingAs($this->multi)
        ->get('/epembayaran/dashboard')
        ->assertOk()
        ->assertSee(__('apps.epembayaran.name'))
        ->assertSee(__('apps.epembayaran.tagline'))
        ->assertSee('alt="' . __('apps.epembayaran.name') . '"', false);
});

test('label submenu sidebar ter-truncate dengan tooltip teks lengkap', function () {
    $this->actingAs($this->administrator)
        ->get('/epembayaran/dashboard')
        ->assertOk()
        ->assertSee('block min-w-0 truncate', false)
        ->assertSee('data-tooltip-text="Tagihan Mahasiswa Belum Diatur"', false)
        ->assertSee('data-tooltip-text="Riwayat Pengaturan Tagihan"', false);
});

test('app switcher mengikuti role aktif termasuk epembayaran untuk admin admisi', function () {
    $this->actingAs($this->multi)
        ->get('/epembayaran/dashboard')
        ->assertOk()
        ->assertSee('/epembayaran/dashboard', false)
        ->assertDontSee('/espmi/dashboard', false);
});
