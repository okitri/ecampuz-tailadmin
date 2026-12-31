<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->administrator = User::where('email', 'oxxivinci.art@gmail.com')->firstOrFail();
    $this->multi = User::where('email', 'muhargawibowo@gmail.com')->firstOrFail();
});

test('pencarian global ada di navbar dan sidebar tidak lagi berisi input pencarian', function () {
    $html = $this->actingAs($this->administrator)
        ->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee('x-model="searchQuery"', false)
        ->assertSee('loadSearchResults', false)
        ->assertSee('/api/search', false)
        ->assertSee(__('header.searchPlaceholder'))
        ->getContent();

    // Input pencarian sidebar sudah dipindah ke navbar (hanya satu input global).
    expect(substr_count($html, 'x-model="searchQuery"'))->toBe(1)
        ->and($html)->toContain('Pengendalian')
        ->and($html)->toContain('Penetapan');
});

test('api pencarian mengembalikan hasil berkategori menu, submenu, dan data', function () {
    // Menu: "Dashboard"
    $this->actingAs($this->multi)
        ->getJson('/api/search?q=dashboard')
        ->assertOk()
        ->assertJsonStructure(['results'])
        ->assertJsonFragment(['type' => 'menu', 'type_label' => __('search.type.menu')]);

    // Submenu ePembayaran: "Mahasiswa" (di bawah Akademik)
    $this->actingAs($this->multi)
        ->getJson('/api/search?q=mahasiswa&module=epembayaran')
        ->assertOk()
        ->assertJsonFragment(['type' => 'submenu', 'type_label' => __('search.type.submenu')]);

    // Data: fakultas hasil seeder
    $this->actingAs($this->multi)
        ->getJson('/api/search?q=agama')
        ->assertOk()
        ->assertJsonFragment(['type' => 'data', 'type_label' => __('search.type.data')]);
});

test('api pencarian kosong mengembalikan daftar kosong', function () {
    $this->actingAs($this->multi)
        ->getJson('/api/search?q=')
        ->assertOk()
        ->assertJson(['results' => []]);
});

test('tidak ada menu Semua Aplikasi di sidebar modul mana pun', function () {
    foreach (['/eadmisi/dashboard' => $this->multi, '/espmi/dashboard' => $this->administrator, '/epembayaran/dashboard' => $this->multi] as $path => $user) {
        $this->actingAs($user)
            ->get($path)
            ->assertOk()
            ->assertDontSee('sidebar.items.allApps')
            ->assertDontSee('>Semua Aplikasi<', false);
    }

    $menu = file_get_contents(app_path('Helpers/MenuHelper.php'));
    expect($menu)->not->toContain('allApps');
});

test('indent submenu sidebar universal ms-6 di semua modul', function () {
    // Modul dengan submenu (eAdmisi tidak punya submenu sehingga ul sama sekali tidak ter-render).
    foreach (['/espmi/dashboard' => $this->administrator, '/epembayaran/dashboard' => $this->multi] as $path => $user) {
        $this->actingAs($user)
            ->get($path)
            ->assertOk()
            ->assertSee('mt-2 space-y-1 ms-6', false)
            ->assertDontSee('ltr:ml-9', false);
    }
});
