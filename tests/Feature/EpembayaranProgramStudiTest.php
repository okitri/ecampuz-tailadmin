<?php

use App\Models\EpembayaranProgramStudi;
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
    $this->get('/epembayaran/akademik/program-studi')->assertRedirect(route('signin'));
    $this->getJson('/epembayaran/akademik/program-studi/data')->assertStatus(401);

    $this->actingAs($this->calon)->get('/epembayaran/akademik/program-studi')->assertForbidden();
    $this->actingAs($this->calon)->getJson('/epembayaran/akademik/program-studi/data')->assertForbidden();
    // Role `admin` lama hanya berakses eAdmisi.
    $this->actingAs($this->admin)->get('/epembayaran/akademik/program-studi')->assertForbidden();
});

test('administrator dan admin admisi dapat membuka halaman program studi read-only', function () {
    foreach ([$this->administrator, $this->multi] as $user) {
        $this->actingAs($user)
            ->get('/epembayaran/akademik/program-studi')
            ->assertOk()
            ->assertSee(__('epembayaranProgramStudi.title'))
            ->assertSee(__('epembayaranProgramStudi.table.code'))
            ->assertSee(__('epembayaranProgramStudi.table.name'))
            ->assertSee(__('epembayaranProgramStudi.table.faculty'))
            ->assertSee(__('epembayaranProgramStudi.table.status'))
            ->assertSee('placeholder="Cari data..."', false)
            ->assertSee('data-tour-trigger', false)
            ->assertSee('data-tour-step', false)
            ->assertSee(__('tour.epembayaranProgramStudi.headerTitle'))
            ->assertSee(__('tour.epembayaranProgramStudi.toolbarTitle'))
            ->assertSee(__('tour.epembayaranProgramStudi.tableTitle'))
            // Menu Akademik -> Program Studi menaut ke halaman ini.
            ->assertSee('/epembayaran/akademik/program-studi', false)
            // Read-only: tidak ada tombol tambah / kolom Aksi.
            ->assertDontSee('>Tambah<', false)
            ->assertDontSee(__('epembayaranMahasiswa.table.actions'));
    }
});

test('data dimuat 10 per batch sesuai lampiran', function () {
    $payload = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/program-studi/data?page=1')
        ->assertOk()
        ->json();

    expect($payload['data'])->toHaveCount(4)
        ->and($payload['meta']['total'])->toBe(4)
        ->and($payload['meta']['per_page'])->toBe(10)
        ->and($payload['meta']['current_page'])->toBe(1)
        ->and($payload['meta']['last_page'])->toBe(1)
        ->and($payload['meta']['has_more'])->toBeFalse()
        ->and($payload['data'][0]['kode'])->toBe('37')
        ->and($payload['data'][0]['nama'])->toBe('PENDIDIKAN AGAMA ISLAM')
        ->and($payload['data'][0]['fakultas'])->toBe('FAKULTAS AGAMA ISLAM')
        ->and($payload['data'][0]['status_label'])->toBe(__('epembayaranProgramStudi.status.active'))
        ->and($payload['data'][1]['kode'])->toBe('38')
        ->and($payload['data'][1]['nama'])->toBe('PERIKANAN')
        ->and($payload['data'][1]['fakultas'])->toBeNull()
        ->and($payload['data'][2]['nama'])->toBe('TEKNIK INFORMATIKA')
        ->and($payload['data'][2]['fakultas'])->toBe('PUSAT')
        ->and($payload['data'][3]['nama'])->toBe('PARIWISATA');
});

test('pencarian cocok berdasarkan kode, nama program studi, dan nama fakultas', function () {
    $names = fn (string $query) => collect(
        $this->actingAs($this->multi)
            ->getJson('/epembayaran/akademik/program-studi/data?q='.urlencode($query))
            ->assertOk()
            ->json('data')
    )->pluck('nama')->all();

    expect($names('37'))->toBe(['PENDIDIKAN AGAMA ISLAM'])
        ->and($names('PERIKANAN'))->toBe(['PERIKANAN'])
        ->and($names('PUSAT'))->toBe(['TEKNIK INFORMATIKA', 'PARIWISATA'])
        ->and($names('AGAMA ISLAM'))->toBe(['PENDIDIKAN AGAMA ISLAM']);
});

test('filter status dan fakultas menyaring data', function () {
    $aktif = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/program-studi/data?status=aktif')
        ->assertOk()
        ->json();

    expect($aktif['meta']['total'])->toBe(4);

    $nonaktif = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/program-studi/data?status=nonaktif')
        ->assertOk()
        ->json();

    expect($nonaktif['meta']['total'])->toBe(0);

    $pusat = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/program-studi/data?fakultas='.urlencode('PUSAT'))
        ->assertOk()
        ->json();

    expect(collect($pusat['data'])->pluck('nama')->all())
        ->toBe(['TEKNIK INFORMATIKA', 'PARIWISATA']);
});

test('pengurutan nama dan ekspor semua data terfilter', function () {
    $sorted = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/program-studi/data?sort=nama&direction=asc')
        ->assertOk()
        ->json('data');

    expect($sorted[0]['nama'])->toBe('PARIWISATA');

    $all = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/program-studi/data?per_page=all&fakultas='.urlencode('PUSAT'))
        ->assertOk()
        ->json();

    expect($all['data'])->toHaveCount(2)
        ->and($all['meta']['total'])->toBe(2);
});

test('seeder memuat persis 4 program studi sesuai lampiran', function () {
    expect(EpembayaranProgramStudi::count())->toBe(4)
        ->and(EpembayaranProgramStudi::where('nama', 'PERIKANAN')->value('fakultas'))->toBeNull()
        ->and(EpembayaranProgramStudi::where('is_active', true)->count())->toBe(4)
        ->and(EpembayaranProgramStudi::pluck('fakultas')->unique()->reject(fn ($f) => $f === null)->values()->all())
        ->toBe(['FAKULTAS AGAMA ISLAM', 'PUSAT']);
});
