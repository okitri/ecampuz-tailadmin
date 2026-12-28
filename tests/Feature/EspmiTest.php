<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->administrator = User::where('email', 'admin.admin@ecampuz.com')->firstOrFail();
    $this->adminAdmisi = User::where('email', 'admin.akademik@ecampuz.com')->firstOrFail();
    $this->admin = User::where('email', 'eadmisi@admin.com')->firstOrFail();
    $this->calon = User::where('email', 'eadmisi@user.com')->firstOrFail();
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

test('showcase administrator kini menautkan eSPMI sebagai modul aktif', function () {
    $this->actingAs($this->administrator)
        ->get('/apps')
        ->assertOk()
        ->assertSee(__('apps.espmi.name'))
        ->assertSee('/espmi/dashboard', false)
        ->assertSee('/eadmisi/dashboard', false)
        ->assertDontSee('/eportal/dashboard', false);
});
