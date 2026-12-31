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

test('pencarian sidebar terikat ke state dan memfilter menu serta submenu', function () {
    $html = $this->actingAs($this->administrator)
        ->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee('x-model="searchQuery"', false)
        ->assertSee('matchesSub(', false)
        ->assertSee('matchesGroup(', false)
        ->assertSee('isSearchOpen(', false)
        ->assertSee(__('sidebar.searchEmpty'))
        ->getContent();

    // Label menu & submenu hadir sebagai data pencarian (label terjemahan).
    expect($html)->toContain('Pengendalian')
        ->and($html)->toContain('Penetapan');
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
