<?php

use App\Models\Jenjang;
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
    $this->get('/epembayaran/akademik/jenjang')->assertRedirect(route('signin'));
    $this->getJson('/epembayaran/akademik/jenjang/data')->assertStatus(401);

    $this->actingAs($this->calon)->get('/epembayaran/akademik/jenjang')->assertForbidden();
    $this->actingAs($this->calon)->getJson('/epembayaran/akademik/jenjang/data')->assertForbidden();
    // Role `admin` lama hanya berakses eAdmisi.
    $this->actingAs($this->admin)->get('/epembayaran/akademik/jenjang')->assertForbidden();
});

test('administrator dan admin admisi dapat membuka halaman jenjang read-only', function () {
    foreach ([$this->administrator, $this->multi] as $user) {
        $this->actingAs($user)
            ->get('/epembayaran/akademik/jenjang')
            ->assertOk()
            ->assertSee(__('epembayaranJenjang.title'))
            ->assertSee(__('epembayaranJenjang.table.no'))
            ->assertSee(__('epembayaranJenjang.table.code'))
            ->assertSee(__('epembayaranJenjang.table.name'))
            ->assertSee('placeholder="Cari data..."', false)
            ->assertSee('data-tour-trigger', false)
            ->assertSee('data-tour-step', false)
            ->assertSee(__('tour.epembayaranJenjang.headerTitle'))
            ->assertSee(__('tour.epembayaranJenjang.toolbarTitle'))
            ->assertSee(__('tour.epembayaranJenjang.tableTitle'))
            // Menu Akademik -> Jenjang menaut ke halaman ini.
            ->assertSee('/epembayaran/akademik/jenjang', false)
            // Read-only: tidak ada tombol tambah / kolom Aksi.
            ->assertDontSee('>Tambah<', false)
            ->assertDontSee(__('epembayaranMahasiswa.table.actions'));
    }
});

test('data dimuat 10 per batch sesuai lampiran', function () {
    $payload = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/jenjang/data?page=1')
        ->assertOk()
        ->json();

    expect($payload['data'])->toHaveCount(10)
        ->and($payload['meta']['total'])->toBe(10)
        ->and($payload['meta']['per_page'])->toBe(10)
        ->and($payload['meta']['current_page'])->toBe(1)
        ->and($payload['meta']['last_page'])->toBe(1)
        ->and($payload['meta']['has_more'])->toBeFalse()
        ->and($payload['data'][0]['kode'])->toBe('D3')
        ->and($payload['data'][0]['nama'])->toBe('Diploma 3')
        ->and($payload['data'][2]['kode'])->toBe('S1')
        ->and($payload['data'][2]['nama'])->toBe('strata1')
        ->and($payload['data'][7]['kode'])->toBe('NON-AKAD')
        ->and($payload['data'][7]['nama'])->toBe('NON-AKADEMIK')
        ->and($payload['data'][9]['kode'])->toBe('Sp-1')
        ->and($payload['data'][9]['nama'])->toBe('Spesialis');
});

test('pencarian cocok berdasarkan kode dan nama jenjang', function () {
    $names = fn (string $query) => collect(
        $this->actingAs($this->multi)
            ->getJson('/epembayaran/akademik/jenjang/data?q='.urlencode($query))
            ->assertOk()
            ->json('data')
    )->pluck('nama')->all();

    expect($names('S1'))->toBe(['strata1'])
        ->and($names('diploma'))->toBe(['Diploma 3', 'Diploma 4', 'Diploma2', 'Diploma 1'])
        ->and($names('NON'))->toBe(['NON-AKADEMIK'])
        ->and($names('tidakada'))->toBe([]);
});

test('pengurutan kode dan nama serta ekspor semua data terfilter', function () {
    $byNamaAsc = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/jenjang/data?sort=nama&direction=asc')
        ->assertOk()
        ->json('data');

    expect($byNamaAsc[0]['nama'])->toBe('Diploma 1');

    $byKodeDesc = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/jenjang/data?sort=kode&direction=desc')
        ->assertOk()
        ->json('data');

    expect($byKodeDesc[0]['kode'])->toBe('Sp-1');

    $all = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/jenjang/data?per_page=all&q='.urlencode('strata'))
        ->assertOk()
        ->json();

    expect($all['data'])->toHaveCount(3)
        ->and($all['meta']['total'])->toBe(3);
});

test('seeder memuat persis 10 jenjang sesuai lampiran', function () {
    expect(Jenjang::count())->toBe(10)
        ->and(Jenjang::where('nama', 'Profesi')->value('kode'))->toBe('PR')
        ->and(Jenjang::where('kode', 'NON-AKAD')->value('nama'))->toBe('NON-AKADEMIK')
        ->and(Jenjang::orderBy('id')->pluck('kode')->all())
        ->toBe(['D3', 'D4', 'S1', 'S2', 'S3', 'D2', 'D1', 'NON-AKAD', 'PR', 'Sp-1']);
});
