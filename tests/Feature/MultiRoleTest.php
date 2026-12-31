<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->multi = User::where('email', 'muhargawibowo@gmail.com')->firstOrFail();
    $this->administrator = User::where('email', 'oxxivinci.art@gmail.com')->firstOrFail();
    $this->calon = User::factory()->create(['email' => 'test-calon@test.local', 'role' => User::ROLE_CALON]);
});

test('akun admin admisi memiliki dua role sejak seed', function () {
    expect($this->multi->allRoles())->toBe([User::ROLE_ADMIN_ADMISI, User::ROLE_ADMIN_SPMI])
        ->and($this->multi->role)->toBe(User::ROLE_ADMIN_ADMISI)
        ->and($this->multi->activeRole())->toBe(User::ROLE_ADMIN_ADMISI)
        ->and($this->multi->roleLabel())->toBe(__('header.userRoleAdminAdmisi'));
});

test('role aktif menentukan akses modul: admin-admisi tidak bisa eSPMI, admin-spmi tidak bisa eAdmisi', function () {
    $this->actingAs($this->multi);
    $this->get('/espmi/dashboard')->assertForbidden();
    $this->get('/eadmisi/dashboard')->assertOk();

    // Ganti peran selalu diarahkan ke showcase dulu, bukan dashboard modulnya.
    $this->post('/switch-role', ['role' => User::ROLE_ADMIN_SPMI])
        ->assertRedirect(route('apps.index'));

    expect(session('active_role'))->toBe(User::ROLE_ADMIN_SPMI)
        ->and($this->multi->fresh()->roleLabel())->toBe(__('header.userRoleAdminSpmi'));

    $this->get('/espmi/dashboard')->assertOk();
    $this->get('/eadmisi/dashboard')->assertForbidden();
    $this->get('/eadmisi/periode')->assertForbidden();

    $this->post('/switch-role', ['role' => User::ROLE_ADMIN_ADMISI])
        ->assertRedirect('/apps');

    expect(session('active_role'))->toBe(User::ROLE_ADMIN_ADMISI);
    $this->get('/eadmisi/dashboard')->assertOk();
    $this->get('/espmi/dashboard')->assertForbidden();
});

test('ganti peran ke role yang tidak dimiliki ditolak', function () {
    $this->actingAs($this->multi)
        ->post('/switch-role', ['role' => User::ROLE_ADMINISTRATOR])
        ->assertSessionHasErrors('role');

    $this->actingAs($this->calon)
        ->post('/switch-role', ['role' => User::ROLE_ADMIN_SPMI])
        ->assertSessionHasErrors('role');

    // Guest diarahkan oleh middleware auth (redirectGuestsTo = route home `signin`).
    $this->post('/switch-role', ['role' => User::ROLE_ADMINISTRATOR])
        ->assertRedirect('/');
});

test('menu Ubah Peran hanya tampil untuk user multi-role', function () {
    $this->actingAs($this->multi)
        ->get('/eadmisi/dashboard')
        ->assertOk()
        ->assertSee(__('userDropdown.switchRole'))
        ->assertSee(__('header.userRoleAdminSpmi'));

    $this->actingAs($this->calon)
        ->get('/calon/dashboard')
        ->assertOk()
        ->assertDontSee(__('userDropdown.switchRole'));
});

test('label dropdown profil memakai Profil/Pengaturan/Bahasa/Keluar tanpa Support', function () {
    $this->actingAs($this->multi)
        ->get('/eadmisi/dashboard')
        ->assertOk()
        ->assertSee(__('userDropdown.editProfile'))
        ->assertSee(__('userDropdown.accountSettings'))
        ->assertSee(__('userDropdown.language'))
        ->assertSee(__('userDropdown.signOut'))
        ->assertDontSee('Edit profile')
        ->assertDontSee('Account settings')
        ->assertDontSee('Sign out')
        ->assertDontSee(__('userDropdown.support', [], 'en'));
});

test('brand sidebar eSPMI menampilkan eSPMI untuk semua role yang mengaksesnya', function () {
    $this->actingAs($this->administrator)
        ->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee(__('apps.espmi.name'))
        ->assertSee(__('apps.espmi.tagline'));

    $this->actingAs($this->multi);
    $this->post('/switch-role', ['role' => User::ROLE_ADMIN_SPMI]);

    $this->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee(__('apps.espmi.name'))
        ->assertSee(__('apps.espmi.tagline'));
});

test('showcase mengikuti role aktif: admin-spmi hanya melihat eSPMI', function () {
    $this->actingAs($this->multi);

    $this->get('/apps')
        ->assertOk()
        ->assertSee(__('apps.eadmisi.name'))
        ->assertDontSee(__('apps.espmi.name'));

    $this->post('/switch-role', ['role' => User::ROLE_ADMIN_SPMI]);

    $this->get('/apps')
        ->assertOk()
        ->assertSee(__('apps.espmi.name'))
        ->assertDontSee(__('apps.eadmisi.name'));

    $this->actingAs($this->administrator)
        ->get('/apps')
        ->assertOk()
        ->assertSee(__('apps.eadmisi.name'))
        ->assertSee(__('apps.espmi.name'));
});

test('showcase Admin Admisi menghitung modul aktif implemented miliknya (ePortal tidak terhitung)', function () {
    // Implemented + akses Admin Admisi: eAdmisi & ePembayaran (ePortal disabled).
    expect($this->multi->moduleCountForShowcase())->toBe(2);

    $this->actingAs($this->multi)
        ->get('/apps')
        ->assertOk()
        ->assertSee(__('apps.subtitle', ['role' => __('header.userRoleAdminAdmisi'), 'count' => 2]))
        ->assertSee(__('apps.epembayaran.name'));
});

test('favicon memakai logo brand navbar showcase dan tombol bantuan ke WhatsApp', function () {
    $this->actingAs($this->administrator)
        ->get('/apps')
        ->assertOk()
        ->assertSee('favicon.ico', false)
        ->assertSee('apple-touch-icon', false)
        ->assertSee('https://wa.me/628112534835', false);

    expect(file_exists(public_path('favicon.ico')))->toBeTrue();
});

test('store bahasa hanya menawarkan Inggris dan Indonesia', function () {
    $js = file_get_contents(resource_path('js/app.js'));

    expect($js)->toContain('"en"')
        ->and($js)->toContain('"id"')
        ->and($js)->toContain('flag-id.svg')
        ->and($js)->not->toContain('"ar"')
        ->and($js)->not->toContain('flag-sa.svg')
        ->and($js)->not->toContain('"es"')
        ->and($js)->not->toContain('"de"');

    expect(file_exists(public_path('assets/images/icons/flag-id.svg')))->toBeTrue();
});
