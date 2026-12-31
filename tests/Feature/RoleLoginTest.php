<?php

use App\Mail\MagicLinkMail;
use App\Models\MagicLoginToken;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->adminAdmisi = User::where('email', 'muhargawibowo@gmail.com')->firstOrFail();
    $this->admin = User::factory()->create(['email' => 'test-admin@test.local', 'role' => User::ROLE_ADMIN]);
    $this->calon = User::factory()->create(['email' => 'test-calon@test.local', 'role' => User::ROLE_CALON]);
    $this->administrator = User::where('email', 'oxxivinci.art@gmail.com')->firstOrFail();
});

test('akun admin admisi ter-seed dengan role dan akses dua modul', function () {
    expect($this->adminAdmisi->role)->toBe(User::ROLE_ADMIN_ADMISI)
        ->and($this->adminAdmisi->modules())->toBe(['eadmisi', 'eportal', 'epembayaran'])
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

test('dashboard ePortal tertutup untuk admin dan calon', function () {
    $this->actingAs($this->admin)->get('/eportal/dashboard')->assertForbidden();
    $this->actingAs($this->calon)->get('/eportal/dashboard')->assertForbidden();
});

test('beranda / mengarahkan tiap role ke path sesuai role-nya', function () {
    $this->actingAs($this->adminAdmisi)->get('/')->assertRedirect('/apps');
    $this->actingAs($this->admin)->get('/')->assertRedirect('/eadmisi/dashboard');
    $this->actingAs($this->calon)->get('/')->assertRedirect('/calon/dashboard');
});

test('login magic link sebagai admin admisi diarahkan ke pemilih modul', function () {
    Mail::fake();

    $this->post('/signin', ['email' => 'muhargawibowo@gmail.com'])
        ->assertRedirect(route('login.magic.sent'));

    Mail::assertSent(MagicLinkMail::class, fn ($mail) => $mail->hasTo('muhargawibowo@gmail.com'));

    $token = MagicLoginToken::where('user_id', $this->adminAdmisi->id)->latest('id')->firstOrFail();
    $plain = null;
    // Token mentah dikirim lewat URL di mailable — ambil dari URL hasil generate ulang tidak mungkin,
    // jadi verifikasi memakai token dari mail yang tertangkap.
    $captured = null;
    Mail::assertSent(MagicLinkMail::class, function ($mail) use (&$captured) {
        $captured = $mail;
        return true;
    });
    preg_match('/token=([^&]+)/', $captured->url, $m);
    $plain = urldecode($m[1] ?? '');

    $this->get($captured->url)->assertRedirect('/apps');
    $this->assertAuthenticatedAs($this->adminAdmisi);
    expect(MagicLoginToken::find($token->id)->used_at)->not->toBeNull();
});

test('login magic link sebagai admin tetap langsung ke dashboard eAdmisi', function () {
    $url = magicLinkUrlFor($this->admin);

    $this->get($url)->assertRedirect('/eadmisi/dashboard');
    $this->assertAuthenticatedAs($this->admin);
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

test('administrator login magic link diarahkan ke showcase katalog paket dan hanya modul ada yang bisa diklik', function () {
    $this->get(magicLinkUrlFor($this->administrator))->assertRedirect('/apps');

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

test('login magic link sebagai calon tetap langsung ke dashboard calon', function () {
    $this->get(magicLinkUrlFor($this->calon))->assertRedirect('/calon/dashboard');
    $this->assertAuthenticatedAs($this->calon);
});


/** Hasilkan URL magic link bertanda tangan untuk user (pemakaian test). */
function magicLinkUrlFor(User $user): string
{
    $token = MagicLoginToken::issueFor($user);

    return URL::signedRoute('login.magic.verify', ['token' => $token]);
}
