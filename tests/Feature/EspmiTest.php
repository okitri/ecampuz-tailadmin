<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->administrator = User::where('email', 'oxxivinci.art@gmail.com')->firstOrFail();
    $this->adminAdmisi = User::where('email', 'muhargawibowo@gmail.com')->firstOrFail();
    $this->admin = User::factory()->create(['email' => 'test-admin@test.local', 'role' => User::ROLE_ADMIN]);
    $this->calon = User::factory()->create(['email' => 'test-calon@test.local', 'role' => User::ROLE_CALON]);
});

test('administrator dapat membuka dashboard eSPMI', function () {
    $this->actingAs($this->administrator)
        ->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee(__('espmi.stats.auditee'))
        ->assertSee(__('espmi.stats.institutions'))
        ->assertSee(__('espmi.stats.standards'))
        ->assertSee(__('espmi.stats.highRisk'))
        ->assertSee(__('espmi.filter.institution'))
        ->assertSee(__('espmi.filter.year'))
        ->assertSee(__('espmi.filter.auditee'))
        ->assertSee(__('espmi.readiness.title'))
        ->assertSee(__('espmi.average.title'))
        ->assertSee(__('espmi.risk.title'))
        ->assertSee('BAN-PT')
        ->assertSee('data-dashboard-chart="espmi-average"', false)
        ->assertSee('data-dashboard-chart="espmi-readiness"', false)
        ->assertSee('data-dashboard-chart="espmi-risk"', false);
});

test('dashboard eSPMI tertutup untuk role lain dan guest', function () {
    $this->get('/espmi/dashboard')->assertRedirect(route('signin'));

    $this->actingAs($this->adminAdmisi)->get('/espmi/dashboard')->assertForbidden();
    $this->actingAs($this->admin)->get('/espmi/dashboard')->assertForbidden();
    $this->actingAs($this->calon)->get('/espmi/dashboard')->assertForbidden();
});

test('sidebar eSPMI memakai menu SPMI dan app switcher menautkan eSPMI aktif', function () {
    $this->actingAs($this->administrator)
        ->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee(__('sidebar.items.penetapan'))
        ->assertSee(__('sidebar.items.pelaksanaan'))
        ->assertSee(__('sidebar.items.evaluasiAmi'))
        ->assertSee(__('sidebar.items.manajemenReferensi'))
        ->assertSee(__('apps.activeModulesTitle'))
        ->assertSee(__('apps.espmi.name'))
        ->assertSee('/espmi/dashboard', false)
        ->assertSee('/eadmisi/dashboard', false);
});

test('sidebar eSPMI tidak menampilkan menu Semua Aplikasi', function () {
    $this->actingAs($this->administrator)
        ->get('/espmi/dashboard')
        ->assertOk()
        ->assertDontSee('Semua Aplikasi');
});

test('app switcher eSPMI hanya menampilkan modul role aktif, bukan gabungan semua role', function () {
    $multi = User::where('email', 'muhargawibowo@gmail.com')->firstOrFail();

    // Role aktif Admin SPMI: switcher hanya eSPMI, eAdmisi tidak muncul.
    $this->actingAs($multi);
    $this->post('/switch-role', ['role' => User::ROLE_ADMIN_SPMI])->assertRedirect(route('apps.index'));

    $this->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee(__('apps.espmi.name'))
        ->assertSee('/espmi/dashboard', false)
        ->assertDontSee(__('apps.eadmisi.name'))
        ->assertDontSee('/eadmisi/dashboard', false);

    // Role aktif Admin Admisi: switcher hanya eAdmisi, eSPMI tidak muncul.
    $this->post('/switch-role', ['role' => User::ROLE_ADMIN_ADMISI])->assertRedirect(route('apps.index'));

    $this->get('/eadmisi/dashboard')
        ->assertOk()
        ->assertSee(__('apps.eadmisi.name'))
        ->assertDontSee(__('apps.espmi.name'));
});

test('app switcher administrator menampilkan katalog penuh termasuk modul disabled dan logo mCampuz', function () {
    $this->actingAs($this->administrator)
        ->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee(__('apps.eregistrasi.name'))
        ->assertSee(__('apps.mcampuz.name'))
        ->assertSee('logo-mcampuz.png', false)
        ->assertSee(__('apps.notAvailable'))
        ->assertSee('/espmi/dashboard', false)
        ->assertSee('/eadmisi/dashboard', false);
});

test('showcase memakai logo khusus mCampuz dari katalog', function () {
    $catalog = app(\App\Http\Controllers\AppsController::class)->catalog();
    $mcampuz = collect($catalog)->firstWhere('key', 'mcampuz');

    expect($mcampuz['logo'])->toBe('/assets/images/logo/logo-mcampuz.png')
        ->and(file_exists(public_path('assets/images/logo/logo-mcampuz.png')))->toBeTrue();

    $this->actingAs($this->administrator)
        ->get('/apps')
        ->assertOk()
        ->assertSee('logo-mcampuz.png', false);
});

test('label menu sidebar eSPMI rata kiri dengan struktur teks truncate', function () {
    $this->actingAs($this->administrator)
        ->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee('menu-item-text flex min-w-0 flex-1 items-center gap-2 text-start', false)
        ->assertSee('block min-w-0 truncate', false)
        ->assertSee('[&>svg]:size-5', false)
        ->assertSee('data-tooltip-text="Pengendalian', false);
});

test('semua select aplikasi memakai komponen combobox', function () {
    $appViews = [
        resource_path('views/components/main/eadmisi/periode/form-modal.blade.php'),
        resource_path('views/components/main/eadmisi/program-studi/form-fields.blade.php'),
        resource_path('views/components/main/dashboard/espmi/dashboard-filters.blade.php'),
        resource_path('views/components/main/dashboard/espmi/average-chart.blade.php'),
        resource_path('views/components/main/dashboard/calon/biodata-modal.blade.php'),
    ];

    foreach ($appViews as $file) {
        $content = file_get_contents($file);
        expect($content)->not->toContain('<select')
            ->and($content)->toContain('x-ui.combobox');
    }

    foreach (['/eadmisi/periode', '/eadmisi/program-studi/create', '/espmi/dashboard'] as $path) {
        $user = str_contains($path, 'espmi')
            ? User::where('email', 'oxxivinci.art@gmail.com')->firstOrFail()
            : $this->admin;

        $this->actingAs($user)
            ->get($path)
            ->assertOk()
            ->assertSee('data-slot="combobox"', false)
            ->assertDontSee('<select', false);
    }
});

test('showcase administrator kini menautkan eSPMI sebagai modul aktif', function () {
    $this->actingAs($this->administrator)
        ->get('/apps')
        ->assertOk()
        ->assertSee(__('apps.espmi.name'))
        ->assertSee('/espmi/dashboard', false)
        ->assertSee('/eadmisi/dashboard', false)
        ->assertDontSee('/eportal/dashboard', false);
});
