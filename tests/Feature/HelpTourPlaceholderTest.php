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
});

test('ikon bantuan di kiri tombol aksi membuka tour halaman pada list data', function () {
    $this->actingAs($this->admin)
        ->get('/eadmisi/periode')
        ->assertOk()
        ->assertSee('data-tour-trigger', false)
        ->assertSee('data-tour-step', false)
        ->assertSee(__('tour.periode.headerTitle'))
        ->assertSee(__('tour.periode.addTitle'))
        ->assertSee(__('tour.periode.toolbarTitle'))
        ->assertSee(__('tour.periode.tableTitle'));

    $this->actingAs($this->admin)
        ->get('/eadmisi/program-studi')
        ->assertOk()
        ->assertSee('data-tour-trigger', false)
        ->assertSee('data-tour-step', false)
        ->assertSee(__('tour.programStudi.headerTitle'))
        ->assertSee(__('tour.programStudi.addTitle'))
        ->assertSee(__('tour.programStudi.toolbarTitle'))
        ->assertSee(__('tour.programStudi.tableTitle'));
});

test('tour halaman tersedia di dashboard eAdmisi, eSPMI, dan ePembayaran', function () {
    $this->actingAs($this->admin)
        ->get('/eadmisi/dashboard')
        ->assertOk()
        ->assertSee('data-tour-trigger', false)
        ->assertSee(__('tour.dashboard.headerTitle'))
        ->assertSee(__('tour.dashboard.customizeTitle'))
        ->assertSee(__('tour.dashboard.gridTitle'));

    $this->actingAs($this->administrator)
        ->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee('data-tour-trigger', false)
        ->assertSee(__('tour.espmi.headerTitle'))
        ->assertSee(__('tour.espmi.filtersTitle'));

    $this->actingAs($this->adminAdmisi)
        ->get('/epembayaran/dashboard')
        ->assertOk()
        ->assertSee('data-tour-trigger', false)
        ->assertSee(__('tour.epembayaran.headerTitle'))
        ->assertSee(__('tour.epembayaran.filtersTitle'));
});

test('engine tour terdaftar di app.js dan memakai atribut langkah standar', function () {
    $app = file_get_contents(resource_path('js/app.js'));
    $tour = file_get_contents(resource_path('js/ui/tour.js'));

    expect($app)->toContain('initTour');
    expect($tour)->toContain('data-tour-trigger')
        ->and($tour)->toContain('data-tour-step')
        ->and($tour)->toContain('data-tour-title')
        ->and($tour)->toContain('data-tour-desc');
});

test('placeholder pencarian datatable standar Cari data...', function () {
    expect(__('periode.searchPlaceholder'))->toBe('Cari data...')
        ->and(__('programStudi.searchPlaceholder'))->toBe('Cari data...');

    $this->actingAs($this->admin)
        ->get('/eadmisi/program-studi')
        ->assertOk()
        ->assertSee('placeholder="Cari data..."', false);
});

test('placeholder input dan textarea aplikasi memakai format Masukkan [nama_label]', function () {
    foreach ([
        'periode.form.academicYearPlaceholder',
        'programStudi.form.codePlaceholder',
        'programStudi.form.labelNimPlaceholder',
        'programStudi.form.labelRegNoPlaceholder',
        'programStudi.form.namePlaceholder',
        'programStudi.form.jurusanPlaceholder',
        'programStudi.form.passingGradePlaceholder',
        'biodata.phonePlaceholder',
        'login.emailPlaceholder',
    ] as $key) {
        expect(__($key))->toStartWith('Masukkan ');
    }

    $this->actingAs($this->admin)
        ->get('/eadmisi/program-studi/create')
        ->assertOk()
        ->assertSee('placeholder="Masukkan Kode Program Studi"', false)
        ->assertSee('placeholder="Masukkan Nama Program Studi"', false)
        ->assertSee('placeholder="Masukkan Passing Grade"', false);

    $this->actingAs($this->admin)
        ->get('/eadmisi/periode')
        ->assertOk()
        ->assertSee('placeholder="Masukkan Tahun Akademik"', false);
});

test('placeholder combobox aplikasi memakai format Pilih [nama_label]', function () {
    foreach ([
        'periode.form.semesterPlaceholder',
        'programStudi.form.levelPlaceholder',
        'programStudi.form.programPlaceholder',
        'espmi.filter.institutionPlaceholder',
        'espmi.filter.yearPlaceholder',
        'espmi.filter.auditeePlaceholder',
        'epembayaran.filter.academicYearPlaceholder',
        'epembayaran.filter.semesterPlaceholder',
    ] as $key) {
        expect(__($key))->toStartWith('Pilih ');
    }

    $this->actingAs($this->admin)
        ->get('/eadmisi/program-studi/create')
        ->assertOk()
        ->assertSee('placeholder="Pilih Jenjang Akademik"', false)
        ->assertSee('placeholder="Pilih Program"', false);
});
