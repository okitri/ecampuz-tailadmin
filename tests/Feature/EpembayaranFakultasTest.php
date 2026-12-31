<?php

use App\Models\Fakultas;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->administrator = User::where('email', 'oxxivinci.art@gmail.com')->firstOrFail();
    $this->multi = User::where('email', 'muhargawibowo@gmail.com')->firstOrFail();
    $this->admin = User::factory()->create(['email' => 'test-admin@test.local', 'role' => User::ROLE_ADMIN]);
    $this->calon = User::factory()->create(['email' => 'test-calon@test.local', 'role' => User::ROLE_CALON]);
});

test('guest diarahkan ke signin dan role tanpa akses epembayaran ditolak', function () {
    $this->get('/epembayaran/akademik/fakultas')->assertRedirect(route('signin'));
    $this->getJson('/epembayaran/akademik/fakultas/data')->assertStatus(401);

    $this->actingAs($this->calon)->get('/epembayaran/akademik/fakultas')->assertForbidden();
    $this->actingAs($this->calon)->getJson('/epembayaran/akademik/fakultas/data')->assertForbidden();
    // Role `admin` lama hanya berakses eAdmisi.
    $this->actingAs($this->admin)->get('/epembayaran/akademik/fakultas')->assertForbidden();
});

test('administrator dan admin admisi dapat membuka halaman fakultas read-only', function () {
    foreach ([$this->administrator, $this->multi] as $user) {
        $this->actingAs($user)
            ->get('/epembayaran/akademik/fakultas')
            ->assertOk()
            ->assertSee(__('epembayaranFakultas.title'))
            ->assertSee(__('epembayaranFakultas.table.no'))
            ->assertSee(__('epembayaranFakultas.table.code'))
            ->assertSee(__('epembayaranFakultas.table.name'))
            ->assertSee('placeholder="Cari data..."', false)
            ->assertSee('data-tour-trigger', false)
            ->assertSee('data-tour-step', false)
            ->assertSee(__('tour.epembayaranFakultas.headerTitle'))
            ->assertSee(__('tour.epembayaranFakultas.toolbarTitle'))
            ->assertSee(__('tour.epembayaranFakultas.tableTitle'))
            // Menu Akademik -> Fakultas menaut ke halaman ini.
            ->assertSee('/epembayaran/akademik/fakultas', false)
            // Read-only: tidak ada tombol tambah / aksi baris / detail.
            ->assertDontSee('>Tambah<', false)
            ->assertDontSee(__('epembayaranMahasiswa.table.actions'));
    }
});

test('data dimuat 10 per batch sesuai lampiran', function () {
    $payload = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/fakultas/data?page=1')
        ->assertOk()
        ->json();

    expect($payload['data'])->toHaveCount(2)
        ->and($payload['meta']['total'])->toBe(2)
        ->and($payload['meta']['per_page'])->toBe(10)
        ->and($payload['meta']['current_page'])->toBe(1)
        ->and($payload['meta']['last_page'])->toBe(1)
        ->and($payload['meta']['has_more'])->toBeFalse()
        ->and($payload['data'][0]['kode'])->toBe('1')
        ->and($payload['data'][0]['nama'])->toBe('PUSAT')
        ->and($payload['data'][1]['kode'])->toBe('11')
        ->and($payload['data'][1]['nama'])->toBe('FAKULTAS AGAMA ISLAM');
});

test('pencarian cocok berdasarkan kode dan nama fakultas', function () {
    $names = fn (string $query) => collect(
        $this->actingAs($this->multi)
            ->getJson('/epembayaran/akademik/fakultas/data?q='.urlencode($query))
            ->assertOk()
            ->json('data')
    )->pluck('nama')->all();

    expect($names('11'))->toBe(['FAKULTAS AGAMA ISLAM'])
        ->and($names('pusat'))->toBe(['PUSAT'])
        ->and($names('AGAMA'))->toBe(['FAKULTAS AGAMA ISLAM'])
        ->and($names('tidakada'))->toBe([]);
});

test('pengurutan kode dan nama serta ekspor semua data terfilter', function () {
    $byKodeDesc = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/fakultas/data?sort=kode&direction=desc')
        ->assertOk()
        ->json('data');

    expect($byKodeDesc[0]['kode'])->toBe('11');

    $byNamaAsc = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/fakultas/data?sort=nama&direction=asc')
        ->assertOk()
        ->json('data');

    expect($byNamaAsc[0]['nama'])->toBe('FAKULTAS AGAMA ISLAM');

    $all = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/fakultas/data?per_page=all')
        ->assertOk()
        ->json();

    expect($all['data'])->toHaveCount(2)
        ->and($all['meta']['total'])->toBe(2);
});

test('seeder memuat persis 2 fakultas sesuai lampiran', function () {
    expect(Fakultas::count())->toBe(2)
        ->and(Fakultas::where('nama', 'PUSAT')->value('kode'))->toBe('1')
        ->and(Fakultas::where('nama', 'FAKULTAS AGAMA ISLAM')->value('kode'))->toBe('11');
    // Nilai fakultas yang sama dengan yang dipakai data Mahasiswa.
    expect(Fakultas::pluck('nama')->all())
        ->toContain('PUSAT', 'FAKULTAS AGAMA ISLAM');
});
