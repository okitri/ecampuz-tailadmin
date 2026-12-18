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
    $this->get('/program-studi')->assertRedirect(route('signin'));
    $this->getJson('/program-studi/data')->assertStatus(401);

    $this->actingAs($this->calon)->get('/program-studi')->assertForbidden();
    $this->actingAs($this->calon)->getJson('/program-studi/data')->assertForbidden();
    $this->actingAs($this->calon)->postJson('/program-studi', [
        'kode' => '9999',
        'nama' => 'Prodi Tes',
        'jenjang' => 'S1',
        'fakultas' => 'Fakultas Tes',
    ])->assertForbidden();
    $this->actingAs($this->calon)->postJson('/program-studi/mass-delete', ['ids' => [1]])->assertForbidden();
});

test('admin dapat membuka halaman program studi', function () {
    $this->actingAs($this->admin)
        ->get('/program-studi')
        ->assertOk()
        ->assertSee(__('programStudi.title'))
        ->assertSee(__('programStudi.add'))
        ->assertSee(__('programStudi.table.code'))
        ->assertSee(__('programStudi.table.name'))
        ->assertSee(__('programStudi.table.level'))
        ->assertSee(__('programStudi.table.faculty'))
        ->assertSee(__('programStudi.table.status'))
        ->assertSee(__('programStudi.deleteSelected'))
        ->assertDontSee(__('programStudi.loadMore'));
});

test('data dimuat 10 per batch dengan meta paginasi dan urutan kode', function () {
    $this->seed(ProgramStudiSeeder::class);
    expect(ProgramStudi::query()->count())->toBe(36);

    $page1 = $this->actingAs($this->admin)
        ->getJson('/program-studi/data?page=1')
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
        ->getJson('/program-studi/data?page=4')
        ->assertOk()
        ->json();

    expect($page4['data'])->toHaveCount(6)
        ->and($page4['data'][0]['no'])->toBe(31)
        ->and($page4['meta']['has_more'])->toBeFalse();
});

test('pencarian, filter jenjang/status, dan sortir bekerja', function () {
    $this->seed(ProgramStudiSeeder::class);

    $search = $this->actingAs($this->admin)
        ->getJson('/program-studi/data?q=Sistem&per_page=all')
        ->assertOk()
        ->json();
    expect(collect($search['data'])->pluck('nama')->all())->toBe(['Sistem Informasi']);

    $d3 = $this->actingAs($this->admin)
        ->getJson('/program-studi/data?jenjang=D3&per_page=all')
        ->assertOk()
        ->json();
    expect($d3['data'])->toHaveCount(4)
        ->and(collect($d3['data'])->pluck('jenjang')->unique()->all())->toBe(['D3']);

    $aktif = $this->actingAs($this->admin)
        ->getJson('/program-studi/data?status=aktif&per_page=all')
        ->assertOk()
        ->json();
    expect($aktif['data'])->toHaveCount(31)
        ->and(collect($aktif['data'])->every(fn ($row) => $row['is_active'] === true))->toBeTrue();

    $sorted = $this->actingAs($this->admin)
        ->getJson('/program-studi/data?sort=kode&direction=desc')
        ->assertOk()
        ->json();
    expect($sorted['data'][0]['kode'])->toBe('1902');
});

test('admin dapat menambah program studi dan validasi duplikat/kode invalid ditolak', function () {
    $this->actingAs($this->admin)
        ->postJson('/program-studi', [
            'kode' => '2001',
            'nama' => 'Teknik Robotika',
            'jenjang' => 'S1',
            'fakultas' => 'Fakultas Teknik',
            'is_active' => true,
        ])
        ->assertCreated()
        ->assertJsonPath('program_studi.kode', '2001')
        ->assertJsonPath('program_studi.jenjang', 'S1');

    expect(ProgramStudi::query()->where('kode', '2001')->exists())->toBeTrue();

    $this->actingAs($this->admin)
        ->postJson('/program-studi', [
            'kode' => '2001',
            'nama' => 'Duplikat',
            'jenjang' => 'S1',
            'fakultas' => 'Fakultas Teknik',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('kode');

    $this->actingAs($this->admin)
        ->postJson('/program-studi', [
            'kode' => '2002',
            'nama' => 'Jenjang Salah',
            'jenjang' => 'S4',
            'fakultas' => 'Fakultas Teknik',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('jenjang');
});

test('admin dapat mengubah, menghapus, dan mass delete program studi', function () {
    $this->seed(ProgramStudiSeeder::class);
    $target = ProgramStudi::query()->where('kode', '1101')->firstOrFail();

    $this->actingAs($this->admin)
        ->putJson("/program-studi/{$target->id}", [
            'kode' => '1101',
            'nama' => 'Teknik Informatika (Ubah)',
            'jenjang' => 'S1',
            'fakultas' => 'Fakultas Teknik',
            'is_active' => false,
        ])
        ->assertOk()
        ->assertJsonPath('program_studi.nama', 'Teknik Informatika (Ubah)')
        ->assertJsonPath('program_studi.is_active', false);

    $this->actingAs($this->admin)
        ->deleteJson("/program-studi/{$target->id}")
        ->assertOk();

    expect(ProgramStudi::query()->find($target->id))->toBeNull();

    $ids = ProgramStudi::query()->limit(3)->pluck('id')->all();

    $this->actingAs($this->admin)
        ->postJson('/program-studi/mass-delete', ['ids' => $ids])
        ->assertOk()
        ->assertJsonPath('deleted_count', 3)
        ->assertJsonPath('message', __('programStudi.messages.massDeleted', ['count' => 3]));

    expect(ProgramStudi::query()->whereIn('id', $ids)->count())->toBe(0);
});
