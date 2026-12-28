<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->adminAdmisi = User::where('email', 'admin.akademik@ecampuz.com')->firstOrFail();
    $this->admin = User::where('email', 'eadmisi@admin.com')->firstOrFail();
    $this->calon = User::where('email', 'eadmisi@user.com')->firstOrFail();
    $this->administrator = User::where('email', 'admin.admin@ecampuz.com')->firstOrFail();
});

test('akun admin admisi ter-seed dengan role dan akses dua modul', function () {
    expect($this->adminAdmisi->role)->toBe(User::ROLE_ADMIN_ADMISI)
        ->and($this->adminAdmisi->modules())->toBe(['eadmisi', 'eportal'])
        ->and($this->adminAdmisi->homePath())->toBe('/apps')
        ->and($this->adminAdmisi->roleLabel())->toBe(__('header.userRoleAdminAdmisi'))
        ->and($this->adminAdmisi->hasModuleAccess('eportal'))->toBeTrue()
        ->and($this->adminAdmisi->isEadmisiAdmin())->toBeTrue();
});

test('admin admisi dapat membuka halaman pemilih modul berisi eAdmisi (ePortal disabled)', function () {
    $this->actingAs($this->adminAdmisi)
        ->get('/apps')
        ->assertOk()
        ->assertSee(__('apps.greeting', ['name' => $this->adminAdmisi->name]))
        ->assertSee(__('apps.eadmisi.name'))
        ->assertDontSee(__('apps.eportal.name'))
        ->assertSee(__('apps.searchPlaceholder'))
        ->assertSee(__('apps.footer'));
});

test('halaman pemilih modul tertutup untuk role lain dan guest', function () {
    $this->get('/apps')->assertRedirect(route('signin'));

    $this->actingAs($this->admin)->get('/apps')->assertForbidden();
    $this->actingAs($this->calon)->get('/apps')->assertForbidden();
});

test('admin admisi dapat membuka dashboard eAdmisi (ePortal masih disabled di katalog)', function () {
    $this->actingAs($this->adminAdmisi)->get('/eadmisi/dashboard')->assertOk();

    // Tetap bisa memakai Data Master eAdmisi.
    $this->actingAs($this->adminAdmisi)->get('/eadmisi/periode')->assertOk();
    $this->actingAs($this->adminAdmisi)->get('/eadmisi/program-studi')->assertOk();
});

test('app switcher tampil di sidebar hanya untuk role multi-modul', function () {
    $this->actingAs($this->adminAdmisi)
        ->get('/eadmisi/dashboard')
        ->assertOk()
        ->assertSee(__('apps.activeModulesTitle'))
        ->assertSee(__('apps.eadmisi.name'))
        ->assertDontSee(__('apps.eportal.name'))
        ->assertDontSee('/eportal/dashboard', false);

    $this->actingAs($this->admin)
        ->get('/eadmisi/dashboard')
        ->assertOk()
        ->assertDontSee(__('apps.activeModulesTitle'));
});

test('dashboard ePortal tertutup untuk admin lama dan calon', function () {
    $this->actingAs($this->admin)->get('/eportal/dashboard')->assertForbidden();
    $this->actingAs($this->calon)->get('/eportal/dashboard')->assertForbidden();
});

test('beranda / mengarahkan tiap role ke path sesuai role-nya', function () {
    $this->actingAs($this->adminAdmisi)->get('/')->assertRedirect('/apps');
    $this->actingAs($this->admin)->get('/')->assertRedirect('/eadmisi/dashboard');
    $this->actingAs($this->calon)->get('/')->assertRedirect('/calon/dashboard');
});

test('login sebagai admin admisi diarahkan ke pemilih modul', function () {
    // Captcha dibuat lewat GET /signin (session), lalu POST dengan jawaban benar.
    $this->get('/signin')->assertOk();
    $answer = session('captcha_answer');

    $response = $this->post('/signin', [
        'email' => 'admin.akademik@ecampuz.com',
        'password' => 'ecampuz^_^',
        'captcha' => $answer,
    ]);

    $response->assertRedirect('/apps');
    $this->assertAuthenticatedAs($this->adminAdmisi);
});

test('login sebagai admin lama tetap langsung ke dashboard eAdmisi', function () {
    $this->get('/signin')->assertOk();
    $answer = session('captcha_answer');

    $this->post('/signin', [
        'email' => 'eadmisi@admin.com',
        'password' => 'ecampuz^_^',
        'captcha' => $answer,
    ])->assertRedirect('/eadmisi/dashboard');
});

test('akun administrator ter-seed dengan role dan showcase penuh', function () {
    expect($this->administrator->role)->toBe(User::ROLE_ADMINISTRATOR)
        ->and($this->administrator->isAdministrator())->toBeTrue()
        ->and($this->administrator->hasModuleAccess('eadmisi'))->toBeTrue()
        ->and($this->administrator->hasModuleAccess('eportal'))->toBeTrue()
        ->and($this->administrator->hasModuleAccess('eregistrasi'))->toBeTrue()
        ->and($this->administrator->homePath())->toBe('/apps')
        ->and($this->administrator->roleLabel())->toBe(__('header.userRole'))
        ->and($this->administrator->moduleCountForShowcase())->toBe(19)
        ->and($this->administrator->isEadmisiAdmin())->toBeTrue();
});

test('administrator login diarahkan ke showcase katalog paket dan hanya modul ada yang bisa diklik', function () {
    $this->get('/signin')->assertOk();
    $answer = session('captcha_answer');

    $this->post('/signin', [
        'email' => 'admin.admin@ecampuz.com',
        'password' => 'ecampuz^_^',
        'captcha' => $answer,
    ])->assertRedirect('/apps');

    $this->actingAs($this->administrator)
        ->get('/apps')
        ->assertOk()
        ->assertSee(__('apps.package'))
        ->assertSee(__('apps.eregistrasi.name'))
        ->assertSee(__('apps.mcampuz.name'))
        ->assertSee(__('apps.eportal.name'))
        ->assertSee('/eadmisi/dashboard', false)
        ->assertDontSee('/eportal/dashboard', false)
        ->assertSee(__('apps.notAvailable'));
});

test('administrator dapat membuka dashboard eAdmisi serta Data Master (ePortal disabled)', function () {
    $this->actingAs($this->administrator)->get('/eadmisi/dashboard')->assertOk();
    $this->actingAs($this->administrator)->get('/eadmisi/periode')->assertOk();
    $this->actingAs($this->administrator)->get('/eadmisi/program-studi')->assertOk();

    $this->actingAs($this->administrator)->get('/')->assertRedirect('/apps');
});

test('struktur path modul eAdmisi memakai prefix /eadmisi dan path lama tidak ada', function () {
    $this->actingAs($this->adminAdmisi)->get('/dashboard')->assertNotFound();
    $this->actingAs($this->adminAdmisi)->get('/periode')->assertNotFound();
    $this->actingAs($this->adminAdmisi)->get('/program-studi')->assertNotFound();
});

test('login sebagai calon tetap langsung ke dashboard calon', function () {
    $this->get('/signin')->assertOk();
    $answer = session('captcha_answer');

    $this->post('/signin', [
        'email' => 'eadmisi@user.com',
        'password' => 'ecampuz^_^',
        'captcha' => $answer,
    ])->assertRedirect('/calon/dashboard');
});
