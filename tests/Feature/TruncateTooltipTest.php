<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->multi = User::where('email', 'admin.admisi@ecampuz.com')->firstOrFail();
    $this->administrator = User::where('email', 'admin.admin@ecampuz.com')->firstOrFail();
});

test('komponen tooltip terdaftar dan hanya tampil saat teks terpotong', function () {
    $js = file_get_contents(resource_path('js/ui/tooltip.js'));
    $index = file_get_contents(resource_path('js/ui/index.js'));

    expect($js)->toContain('scrollWidth > el.clientWidth')
        ->and($js)->toContain('scrollHeight > el.clientHeight')
        ->and($index)->toContain("Alpine.data('uiTooltip', tooltip)");

    expect(file_exists(resource_path('views/components/ui/tooltip/index.blade.php')))->toBeTrue();
});

test('label truncate di sidebar eSPMI dibungkus tooltip teks lengkap', function () {
    $this->actingAs($this->administrator)
        ->get('/espmi/dashboard')
        ->assertOk()
        ->assertSee('data-slot="tooltip"', false)
        ->assertSee('data-tooltip-text="Pengendalian &amp; Peningkatan"', false)
        ->assertSee('role="tooltip"', false);
});

test('label truncate di showcase dan dropdown profil memakai tooltip', function () {
    $this->actingAs($this->multi)
        ->get('/apps')
        ->assertOk()
        ->assertSee('data-slot="tooltip"', false)
        ->assertSee('data-tooltip-text="eAdmisi"', false);

    $this->actingAs($this->multi)
        ->get('/eadmisi/dashboard')
        ->assertOk()
        ->assertSee('data-slot="tooltip"', false)
        ->assertSee('data-tooltip-text="Admin SPMI"', false);
});
