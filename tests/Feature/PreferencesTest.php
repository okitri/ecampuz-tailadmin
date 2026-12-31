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

test('store preferensi mengikat default aksi semua ikon dan pagination', function () {
    $js = file_get_contents(resource_path('js/app.js'));

    expect($js)->toContain('Alpine.store("preferences"')
        ->and($js)->toContain('pref-row-actions')
        ->and($js)->toContain('pref-pagination')
        // default rowActions = "all", pagination = "paged"
        ->and($js)->toContain('=== "menu" ? "menu" : "all"')
        ->and($js)->toContain('=== "infinite" ? "infinite" : "paged"')
        ->and($js)->toContain('preferences-changed');
});

test('binding preferensi tidak meng-x-model input combobox ke store dan memakai value-expr', function () {
    $blade = file_get_contents(resource_path('views/components/main/profile/preferences.blade.php'));
    $combobox = file_get_contents(resource_path('views/components/ui/combobox/index.blade.php'));
    $tooltip = file_get_contents(resource_path('js/ui/tooltip.js'));

    // Input combobox tidak boleh terikat x-model ke store (query internalnya
    // yang menampilkan label) — cukup valueExpr awal + @change ke setter.
    expect($blade)->not->toContain('x-model="$store.preferences')
        ->and($blade)->toContain('value-expr="$store.preferences.rowActions"')
        ->and($blade)->toContain('value-expr="$store.preferences.pagination"')
        ->and($blade)->toContain('@change="$store.preferences.setRowActions($event.detail.value)"')
        ->and($blade)->toContain('@change="$store.preferences.setPagination($event.detail.value)"')
        // Layout baris: label kiri, select kanan
        ->and($blade)->toContain('flex flex-wrap items-start justify-between')
        ->and($blade)->toContain('w-full sm:w-64')
        // Combobox meneruskan valueExpr ke config uiCombobox
        ->and($combobox)->toContain('valueExpr')
        // Tooltip menjangkar ke elemen anak ter-render, bukan trigger contents
        ->and($tooltip)->toContain('anchorEl()')
        ->and($tooltip)->toContain('anchor: trigger');
});

test('halaman Pengaturan menampilkan section Pengaturan Preferensi', function () {
    $this->actingAs($this->multi)
        ->get('/settings')
        ->assertOk()
        ->assertSee(__('profile.preferences.title'))
        ->assertSee(__('profile.preferences.rowActions.title'))
        ->assertSee(__('profile.preferences.rowActions.all'))
        ->assertSee(__('profile.preferences.rowActions.menu'))
        ->assertSee(__('profile.preferences.pagination.title'))
        ->assertSee(__('profile.preferences.pagination.paged'))
        ->assertSee(__('profile.preferences.pagination.infinite'))
        ->assertSee('data-slot="combobox"', false)
        ->assertDontSee('type="radio"', false);
});

test('tombol Butuh Bantuan tampil untuk semua role dan di halaman login', function () {
    // Login (pojok kanan atas)
    $this->get('/signin')
        ->assertOk()
        ->assertSee('https://wa.me/628112534835', false)
        ->assertSee(__('apps.needHelp'));

    // Dropdown profil: item bantuan tampil untuk semua role, di bawah Ubah Peran.
    $this->actingAs($this->multi)
        ->get('/eadmisi/dashboard')
        ->assertOk()
        ->assertSee('https://wa.me/628112534835', false);

    $this->actingAs($this->administrator)
        ->get('/apps')
        ->assertOk()
        ->assertSee('https://wa.me/628112534835', false);
});

test('tabel Periode & Program Studi mendukung mode aksi dan pagination bernomor dari preferensi', function () {
    foreach (['/eadmisi/periode', '/eadmisi/program-studi'] as $path) {
        $this->actingAs($this->multi)
            ->get($path)
            ->assertOk()
            ->assertSee('$store.preferences.rowActions', false)
            ->assertSee('isPaged', false)
            ->assertSee('data-slot="pagination"', false)
            ->assertSee('data-slot="pagination-content"', false)
            ->assertSee('data-slot="pagination-ellipsis"', false)
            ->assertSee('x-for="(item, index) in pages"', false)
            ->assertSee('goToPage(item)', false)
            ->assertSee(__('tablePagination.previous'))
            ->assertSee(__('tablePagination.next'));
    }

    foreach (['periode-table.js', 'program-studi-table.js'] as $file) {
        $js = file_get_contents(resource_path("js/components/{$file}"));
        expect($js)->toContain('get pages()')
            ->and($js)->toContain('ellipsis-end')
            ->and($js)->toContain('ellipsis-start');
    }
});

test('event change combobox diteruskan dari teleport dan didispatch dari scope asli', function () {
    $content = file_get_contents(resource_path('views/components/ui/combobox/content.blade.php'));
    $js = file_get_contents(resource_path('js/ui/combobox.js'));

    // Tanpa .forward dan dispatch dari elemen scope asli, @change di induk
    // combobox tidak pernah menerima pilihan item (clone berada di <body>).
    expect($content)->toContain('x-teleport.forward=')
        ->and($js)->toContain("this.\$refs.input ?? this.\$el")
        ->and($js)->not->toContain("this.\$dispatch('change'");
});

test('halaman Profil tidak lagi memuat Pengaturan Preferensi', function () {
    $this->actingAs($this->multi)
        ->get('/profile')
        ->assertOk()
        ->assertDontSee(__('profile.preferences.title'));
});

test('tombol Unduh CSV dan Cetak memiliki label teks di toolbar tabel', function () {
    foreach (['/eadmisi/periode' => __('periode.exportCsv'), '/eadmisi/program-studi' => __('programStudi.exportCsv')] as $path => $label) {
        $this->actingAs($this->multi)
            ->get($path)
            ->assertOk()
            ->assertSee($label)
            ->assertSee('hidden xl:inline', false);
    }
});

test('menu sidebar Pengaturan mengikuti role aktif (Admin SPMI tidak 403 ke Dashboard eAdmisi)', function () {
    $this->actingAs($this->multi);
    $this->post('/switch-role', ['role' => User::ROLE_ADMIN_SPMI])->assertRedirect(route('apps.index'));

    $settings = $this->get('/settings')->assertOk();
    $settings->assertSee(__('sidebar.items.penetapan'));
    $settings->assertSee('/espmi/dashboard', false);
    $settings->assertDontSee('/eadmisi/dashboard', false);
});
