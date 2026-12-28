<?php

use App\Models\Periode;
use App\Models\User;
use Database\Seeders\PeriodeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->calon = User::factory()->create(['role' => 'calon-mahasiswa']);
});

function makePeriodes(int $count): void
{
    foreach (range(0, $count - 1) as $i) {
        $year = 2015 + intdiv($i, 2);
        Periode::create([
            'tahun_akademik' => "{$year}/".($year + 1),
            'semester' => $i % 2 === 0 ? 'Ganjil' : 'Genap',
            'is_active' => false,
        ]);
    }
}

test('guest diarahkan ke signin dan calon mahasiswa ditolak', function () {
    $this->get('/eadmisi/periode')->assertRedirect(route('signin'));
    $this->getJson('/eadmisi/periode/data')->assertStatus(401);

    $this->actingAs($this->calon)->get('/eadmisi/periode')->assertForbidden();
    $this->actingAs($this->calon)->getJson('/eadmisi/periode/data')->assertForbidden();
});

test('admin dapat membuka halaman periode', function () {
    $this->actingAs($this->admin)
        ->get('/eadmisi/periode')
        ->assertOk()
        ->assertSee(__('periode.title'))
        ->assertSee(__('periode.add'))
        ->assertSee(__('periode.table.academicYear'))
        ->assertSee(__('periode.table.semester'))
        ->assertSee(__('periode.table.status'))
        ->assertSee(__('periode.deleteSelected'))
        ->assertDontSee(__('periode.loadMore'));
});

test('data dimuat 10 per batch dengan meta paginasi', function () {
    makePeriodes(12);

    $page1 = $this->actingAs($this->admin)
        ->getJson('/eadmisi/periode/data?page=1')
        ->assertOk()
        ->json();

    expect($page1['data'])->toHaveCount(10)
        ->and($page1['meta']['total'])->toBe(12)
        ->and($page1['meta']['per_page'])->toBe(10)
        ->and($page1['meta']['current_page'])->toBe(1)
        ->and($page1['meta']['last_page'])->toBe(2)
        ->and($page1['meta']['has_more'])->toBeTrue();

    $page2 = $this->actingAs($this->admin)
        ->getJson('/eadmisi/periode/data?page=2')
        ->assertOk()
        ->json();

    expect($page2['data'])->toHaveCount(2)
        ->and($page2['meta']['has_more'])->toBeFalse();

    $allIds = [...array_column($page1['data'], 'id'), ...array_column($page2['data'], 'id')];
    expect($allIds)->toHaveCount(12)
        ->and(array_unique($allIds))->toHaveCount(12)
        ->and($page2['data'][0]['no'])->toBe(11);
});

test('urutan default mengikuti desain dan hanya satu periode aktif', function () {
    $this->seed(PeriodeSeeder::class);

    $response = $this->actingAs($this->admin)->getJson('/eadmisi/periode/data?page=1')->assertOk()->json();

    expect($response['data'][0]['tahun_akademik'])->toBe('2026/2027')
        ->and($response['data'][0]['semester'])->toBe('Ganjil')
        ->and($response['data'][1]['tahun_akademik'])->toBe('2025/2026')
        ->and($response['data'][1]['semester'])->toBe('Genap')
        ->and($response['data'][1]['is_active'])->toBeTrue()
        ->and($response['data'][1]['status_label'])->toBe(__('periode.status.active'))
        ->and($response['data'][2]['tahun_akademik'])->toBe('2025/2026')
        ->and($response['data'][2]['is_active'])->toBeFalse()
        ->and(Periode::query()->active()->count())->toBe(1);
});

test('pencarian dan filter semester/status menyaring data', function () {
    $this->seed(PeriodeSeeder::class);
    Periode::query()->where('semester', 'Genap')->where('is_active', true)->first()
        ->update(['is_active' => true]);

    $search = $this->actingAs($this->admin)
        ->getJson('/eadmisi/periode/data?q=2025')
        ->assertOk()
        ->json();
    // "2025" cocok dengan 2025/2026 dan 2024/2025 (tahun kedua).
    expect(collect($search['data'])->pluck('tahun_akademik')->unique()->values()->all())
        ->toBe(['2025/2026', '2024/2025']);

    $ganjil = $this->actingAs($this->admin)
        ->getJson('/eadmisi/periode/data?semester=Ganjil&per_page=all')
        ->assertOk()
        ->json();
    expect(collect($ganjil['data'])->pluck('semester')->unique()->all())->toBe(['Ganjil']);

    $aktif = $this->actingAs($this->admin)
        ->getJson('/eadmisi/periode/data?status=aktif')
        ->assertOk()
        ->json();
    expect($aktif['data'])->toHaveCount(1)
        ->and($aktif['data'][0]['is_active'])->toBeTrue();
});

test('sortir tahun akademik naik mengembalikan data terlama lebih dulu', function () {
    $this->seed(PeriodeSeeder::class);

    $response = $this->actingAs($this->admin)
        ->getJson('/eadmisi/periode/data?sort=tahun_akademik&direction=asc')
        ->assertOk()
        ->json();

    expect($response['data'][0]['tahun_akademik'])->toBe('1976/1977');
});

test('admin dapat menambah periode dan duplikat ditolak', function () {
    $this->actingAs($this->admin)
        ->postJson('/eadmisi/periode', [
            'tahun_akademik' => '2030/2031',
            'semester' => 'Ganjil',
            'is_active' => false,
        ])
        ->assertCreated()
        ->assertJsonPath('periode.tahun_akademik', '2030/2031');

    expect(Periode::query()->where('tahun_akademik', '2030/2031')->exists())->toBeTrue();

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/periode', [
            'tahun_akademik' => '2030/2031',
            'semester' => 'Ganjil',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('tahun_akademik');

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/periode', [
            'tahun_akademik' => '2030/2032',
            'semester' => 'Genap',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('tahun_akademik');
});

test('menyimpan sebagai aktif menonaktifkan periode aktif lain', function () {
    $this->seed(PeriodeSeeder::class);

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/periode', [
            'tahun_akademik' => '2030/2031',
            'semester' => 'Genap',
            'is_active' => true,
        ])
        ->assertCreated();

    expect(Periode::query()->active()->count())->toBe(1)
        ->and(Periode::query()->active()->first()->tahun_akademik)->toBe('2030/2031');
});

test('admin dapat mengubah, mengaktifkan, dan menghapus periode', function () {
    $this->seed(PeriodeSeeder::class);
    $target = Periode::query()->where('tahun_akademik', '2026/2027')->firstOrFail();

    $this->actingAs($this->admin)
        ->putJson("/eadmisi/periode/{$target->id}", [
            'tahun_akademik' => '2026/2027',
            'semester' => 'Genap',
            'is_active' => false,
        ])
        ->assertOk()
        ->assertJsonPath('periode.semester', 'Genap');

    $this->actingAs($this->admin)
        ->postJson("/eadmisi/periode/{$target->id}/activate")
        ->assertOk()
        ->assertJsonPath('periode.is_active', true);

    expect(Periode::query()->active()->count())->toBe(1)
        ->and(Periode::query()->active()->first()->id)->toBe($target->id);

    // Periode aktif tidak boleh dihapus.
    $this->actingAs($this->admin)
        ->deleteJson("/eadmisi/periode/{$target->id}")
        ->assertUnprocessable();

    $inactive = Periode::query()->whereKeyNot($target->id)->firstOrFail();
    $this->actingAs($this->admin)
        ->deleteJson("/eadmisi/periode/{$inactive->id}")
        ->assertOk();

    expect(Periode::query()->find($inactive->id))->toBeNull();
});

test('mass delete menghapus yang nonaktif dan melewati periode aktif', function () {
    $this->seed(PeriodeSeeder::class);

    $active = Periode::query()->active()->firstOrFail();
    $inactiveIds = Periode::query()->inactive()->limit(2)->pluck('id')->all();

    $response = $this->actingAs($this->admin)
        ->postJson('/eadmisi/periode/mass-delete', [
            'ids' => [$active->id, ...$inactiveIds],
        ])
        ->assertOk()
        ->assertJsonPath('deleted_count', 2)
        ->assertJsonPath('skipped_count', 1)
        ->json();

    expect($response['message'])->toContain('2')
        ->and(Periode::query()->find($active->id))->not->toBeNull()
        ->and(Periode::query()->inactive()->whereIn('id', $inactiveIds)->count())->toBe(0);
});

test('mass delete hanya periode aktif ditolak dan ids kosong tidak valid', function () {
    $this->seed(PeriodeSeeder::class);
    $active = Periode::query()->active()->firstOrFail();

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/periode/mass-delete', ['ids' => [$active->id]])
        ->assertUnprocessable()
        ->assertJsonPath('message', __('periode.messages.massDeleteActiveOnly'));

    expect(Periode::query()->find($active->id))->not->toBeNull();

    $this->actingAs($this->admin)
        ->postJson('/eadmisi/periode/mass-delete', ['ids' => []])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('ids');
});

test('calon mahasiswa tidak dapat mass delete periode', function () {
    $this->seed(PeriodeSeeder::class);
    $active = Periode::query()->active()->firstOrFail();

    $this->actingAs($this->calon)
        ->postJson('/eadmisi/periode/mass-delete', ['ids' => [$active->id]])
        ->assertForbidden();
});
