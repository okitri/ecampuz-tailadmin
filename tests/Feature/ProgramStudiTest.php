<?php

use App\Models\ProgramStudi;
use App\Models\User;
use Database\Seeders\ProgramStudiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->calon = User::factory()->create(['role' => 'calon-mahasiswa']);
});

test('guest diarahkan ke signin dan calon mahasiswa ditolak', function () {
    $this->get('/eadmisi/program-studi')->assertRedirect(route('signin'));
    $this->getJson('/eadmisi/program-studi/data')->assertStatus(401);

    $this->actingAs($this->calon)->get('/eadmisi/program-studi')->assertForbidden();
    $this->actingAs($this->calon)->getJson('/eadmisi/program-studi/data')->assertForbidden();
    $this->actingAs($this->calon)->postJson('/eadmisi/program-studi', [
        'kode' => '9999',
        'label_nim' => 'TES',
        'nama' => 'Prodi Tes',
        'jurusan' => 'Jurusan Tes',
        'jenjang' => 'S1',
        'program' => 'Reguler',
        'kelompok' => 'Eksakta',
    ])->assertForbidden();
    $this->actingAs($this->calon)->postJson('/eadmisi/program-studi/mass-delete', ['ids' => [1]])->assertForbidden();
});

test('admin dapat membuka halaman program studi', function () {
    $this->actingAs($this->admin)
        ->get('/eadmisi/program-studi')
        ->assertOk()
        ->assertSee(__('programStudi.title'))
        ->assertSee(__('programStudi.add'))
        ->assertSee(__('programStudi.table.code'))
        ->assertSee(__('programStudi.table.name'))
        ->assertSee(__('programStudi.table.level'))
        ->assertSee(__('programStudi.table.jurusan'))
        ->assertSee(__('programStudi.table.status'))
        ->assertSee(__('programStudi.deleteSelected'))
        ->assertDontSee(__('programStudi.loadMore'));
});

test('form tambah/ubah program studi memakai new page dengan semua section', function () {
    $this->actingAs($this->admin)
        ->get('/eadmisi/program-studi/create')
        ->assertOk()
        ->assertSee(__('programStudi.form.createTitle'))
        ->assertSee(__('programStudi.form.codeSection'))
        ->assertSee(__('programStudi.form.identitySection'))
        ->assertSee(__('programStudi.form.settingsSection'))
        ->assertSee(__('programStudi.form.labelNim'))
        ->assertSee(__('programStudi.form.passingGrade'));

    $this->seed(ProgramStudiSeeder::class);
    $target = ProgramStudi::query()->where('kode', '1101')->firstOrFail();

    $this->actingAs($this->admin)
        ->get("/eadmisi/program-studi/{$target->id}/edit")
        ->assertOk()
        ->assertSee(__('programStudi.form.editTitle'))
        ->assertSee('Teknik Informatika');

    // Calon ditolak pada kedua halaman form.
    $this->actingAs($this->calon)->get('/eadmisi/program-studi/create')->assertForbidden();
    $this->actingAs($this->calon)->get("/eadmisi/program-studi/{$target->id}/edit")->assertForbidden();
});

test('halaman form program studi tidak membocorkan JS Alpine sebagai teks', function () {
    $this->actingAs($this->admin)
        ->get('/eadmisi/program-studi/create')
        ->assertOk()
        ->assertSee('x-data="programStudiForm"', false)
        ->assertSee('data-submit-url=', false)
        ->assertSee(__('programStudi.form.save'))
        ->assertDontSee('Object.fromEntries', false)
        ->assertDontSee('payload.errors', false);
});

test('grid field form program studi maksimal 3 kolom per baris', function () {
    $this->actingAs($this->admin)
        ->get('/eadmisi/program-studi/create')
        ->assertOk()
        ->assertSee('sm:grid-cols-2 lg:grid-cols-3', false)
        ->assertDontSee('xl:grid-cols-4', false);

    $rules = file_get_contents(resource_path('../design-rules.md'));
    expect($rules)->toContain('maksimal 3 kolom per baris');
});

test('detail program studi memakai new page dengan layout section sama seperti form', function () {
    $this->seed(ProgramStudiSeeder::class);
    $target = ProgramStudi::query()->where('kode', '1101')->firstOrFail();

    $this->actingAs($this->admin)
        ->get("/eadmisi/program-studi/{$target->id}")
        ->assertOk()
        ->assertSee(__('programStudi.detailTitle'))
        ->assertSee(__('programStudi.form.codeSection'))
        ->assertSee(__('programStudi.form.identitySection'))
        ->assertSee(__('programStudi.form.settingsSection'))
        ->assertSee('Teknik Informatika')
        ->assertSee('1101')
        ->assertSee(__('programStudi.edit'));

    $this->actingAs($this->calon)
        ->get("/eadmisi/program-studi/{$target->id}")
        ->assertForbidden();
});

test('guest diarahkan ke signin dari halaman form program studi', function () {
    $this->seed(ProgramStudiSeeder::class);
    $target = ProgramStudi::query()->where('kode', '1101')->firstOrFail();

    $this->get('/eadmisi/program-studi/create')->assertRedirect(route('signin'));
    $this->get("/eadmisi/program-studi/{$target->id}/edit")->assertRedirect(route('signin'));
});

test('data dimuat 10 per batch dengan meta paginasi dan urutan kode', function () {
    $this->seed(ProgramStudiSeeder::class);
    expect(ProgramStudi::query()->count())->toBe(36);

    $page1 = $this->actingAs($this->admin)
        ->getJson('/eadmisi/program-studi/data?page=1')
        ->assertOk()
        ->json();

    expect($page1['data'])->toHaveCount(10)
        ->and($page1['data'][0]['kode'])->toBe('1101')
        ->and($page1['data'][0]['nama'])->toBe('Teknik Informatika')
        ->and($page1['data'][0]['no'])->toBe(1)
        ->and($page1['meta']['total'])->toBe(36)
        ->and($page1['meta']['per_page'])->toBe(10)
        ->and($page1['meta']['current_page'])->toBe(1)
        ->and($page1['meta']['last_page'])->toBe(4)
        ->and($page1['meta']['has_more'])->toBeTrue();

    $page4 = $this->actingAs($this->admin)
        ->getJson('/eadmisi/program-studi/data?page=4')
        ->assertOk()
        ->json();

    expect($page4['data'])->toHaveCount(6)
        ->and($page4['data'][0]['no'])->toBe(31)
        ->and($page4['meta']['has_more'])->toBeFalse();
});

test('pencarian, filter jenjang/status, dan sortir bekerja', function () {
    $this->seed(ProgramStudiSeeder::class);

    $search = $this->actingAs($this->admin)
        ->getJson('/eadmisi/program-studi/data?q=Sistem&per_page=all')
        ->assertOk()
        ->json();
    expect(collect($search['data'])->pluck('nama')->all())->toBe(['Sistem Informasi']);

    $d3 = $this->actingAs($this->admin)
        ->getJson('/eadmisi/program-studi/data?jenjang=D3&per_page=all')
        ->assertOk()
        ->json();
    expect($d3['data'])->toHaveCount(4)
        ->and(collect($d3['data'])->pluck('jenjang')->unique()->all())->toBe(['D3']);

    $aktif = $this->actingAs($this->admin)
        ->getJson('/eadmisi/program-studi/data?status=aktif&per_page=all')
        ->assertOk()
        ->json();
    expect($aktif['data'])->toHaveCount(31)
        ->and(collect($aktif['data'])->every(fn ($row) => $row['is_active'] === true))->toBeTrue();

    $sorted = $this->actingAs($this->admin)
        ->getJson('/eadmisi/program-studi/data?sort=kode&direction=desc')
        ->assertOk()
        ->json();
    expect($sorted['data'][0]['kode'])->toBe('1902');
});

test('admin dapat menambah program studi dan validasi duplikat/kode invalid ditolak', function () {
    $payload = [
        'kode' => '2001',
        'label_nim' => 'ti',
        'label_no_pendaftaran' => 'df',
        'nama' => 'Teknik Robotika',
        'jurusan' => 'Jurusan Teknik',
        'jenjang' => 'S1',
        'program' => 'Reguler',
        'kelompok' => 'Eksakta',
        'passing_grade' => 80,
        'is_active' => true,
    ];

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/program-studi', $payload)
        ->assertCreated()
        ->assertJsonPath('program_studi.kode', '2001')
        ->assertJsonPath('program_studi.label_nim', 'TI')
        ->assertJsonPath('program_studi.label_no_pendaftaran', 'DF')
        ->assertJsonPath('program_studi.jenjang', 'S1')
        ->assertJsonPath('program_studi.jurusan', 'Jurusan Teknik')
        ->assertJsonPath('program_studi.program', 'Reguler')
        ->assertJsonPath('program_studi.kelompok', 'Eksakta')
        ->assertJsonPath('program_studi.passing_grade', 80);

    expect(ProgramStudi::query()->where('kode', '2001')->exists())->toBeTrue();

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/program-studi', [...$payload, 'nama' => 'Duplikat'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('kode');

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/program-studi', [...$payload, 'kode' => '2002', 'jenjang' => 'S4'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('jenjang');

    // Kode dengan spasi, passing grade di luar rentang, dan label NIM kosong ditolak.
    $this->actingAs($this->admin)
        ->postJson('/eadmisi/program-studi', [...$payload, 'kode' => 'TI 01'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('kode');

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/program-studi', [...$payload, 'kode' => '2003', 'label_nim' => ''])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('label_nim');

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/program-studi', [...$payload, 'kode' => '2004', 'passing_grade' => 101])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('passing_grade');

    // Passing grade kosong/0 disimpan null (fallback jalur).
    $this->actingAs($this->admin)
        ->postJson('/eadmisi/program-studi', [...$payload, 'kode' => '2005', 'passing_grade' => 0])
        ->assertCreated()
        ->assertJsonPath('program_studi.passing_grade', null);
});

test('admin dapat mengubah, menghapus, dan mass delete program studi', function () {
    $this->seed(ProgramStudiSeeder::class);
    $target = ProgramStudi::query()->where('kode', '1101')->firstOrFail();

    $this->actingAs($this->admin)
        ->putJson("/eadmisi/program-studi/{$target->id}", [
            'kode' => '1101',
            'label_nim' => 'TI',
            'label_no_pendaftaran' => null,
            'nama' => 'Teknik Informatika (Ubah)',
            'jurusan' => 'Jurusan Teknik',
            'jenjang' => 'S1',
            'program' => 'Reguler',
            'kelompok' => 'Non Eksakta',
            'passing_grade' => 75,
            'is_active' => false,
        ])
        ->assertOk()
        ->assertJsonPath('program_studi.nama', 'Teknik Informatika (Ubah)')
        ->assertJsonPath('program_studi.is_active', false);

    $this->actingAs($this->admin)
        ->deleteJson("/eadmisi/program-studi/{$target->id}")
        ->assertOk();

    expect(ProgramStudi::query()->find($target->id))->toBeNull();

    $ids = ProgramStudi::query()->limit(3)->pluck('id')->all();

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/program-studi/mass-delete', ['ids' => $ids])
        ->assertOk()
        ->assertJsonPath('deleted_count', 3)
        ->assertJsonPath('message', __('programStudi.messages.massDeleted', ['count' => 3]));

    expect(ProgramStudi::query()->whereIn('id', $ids)->count())->toBe(0);
});
