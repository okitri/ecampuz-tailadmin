<?php

use App\Models\TarifPerAngkatan;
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

    $this->payload = [
        'angkatan' => '2026-Genap',
        'jenis_pembayaran' => 'Mhs aktif 6',
        'gelombang' => '2026 Gelombang-2',
        'program_studi' => 'TEKNIK INFORMATIKA-S1',
        'jalur_masuk' => 'Reguler',
        'pembayaran_awal' => '2026-12-16',
        'pembayaran_akhir' => '2026-12-16',
        'waktu_kuliah' => 'Pagi',
        'tarif' => 1500000,
        'skema_cicilan' => false,
    ];
});

test('guest diarahkan ke signin dan role tanpa akses epembayaran ditolak di semua halaman', function () {
    $tarif = TarifPerAngkatan::firstOrFail();

    $this->get('/epembayaran/pengaturan/tarif-per-angkatan')->assertRedirect(route('signin'));
    $this->getJson('/epembayaran/pengaturan/tarif-per-angkatan/data')->assertStatus(401);
    $this->get('/epembayaran/pengaturan/tarif-per-angkatan/create')->assertRedirect(route('signin'));

    foreach ([$this->calon, $this->admin] as $user) {
        $this->actingAs($user)->get('/epembayaran/pengaturan/tarif-per-angkatan')->assertForbidden();
        $this->actingAs($user)->get('/epembayaran/pengaturan/tarif-per-angkatan/create')->assertForbidden();
        $this->actingAs($user)->get('/epembayaran/pengaturan/tarif-per-angkatan/'.$tarif->id)->assertForbidden();
        $this->actingAs($user)->get('/epembayaran/pengaturan/tarif-per-angkatan/'.$tarif->id.'/edit')->assertForbidden();
        $this->actingAs($user)->getJson('/epembayaran/pengaturan/tarif-per-angkatan/data')->assertForbidden();
        $this->actingAs($user)->postJson('/epembayaran/pengaturan/tarif-per-angkatan', $this->payload)->assertForbidden();
    }
});

test('administrator dan admin admisi dapat membuka halaman tarif per angkatan', function () {
    foreach ([$this->administrator, $this->multi] as $user) {
        $this->actingAs($user)
            ->get('/epembayaran/pengaturan/tarif-per-angkatan')
            ->assertOk()
            ->assertSee(__('epembayaranTarifPerAngkatan.title'))
            ->assertSee(__('epembayaranTarifPerAngkatan.table.angkatan'))
            ->assertSee(__('epembayaranTarifPerAngkatan.table.jenisPembayaran'))
            ->assertSee(__('epembayaranTarifPerAngkatan.table.gelombang'))
            ->assertSee(__('epembayaranTarifPerAngkatan.table.programStudi'))
            ->assertSee(__('epembayaranTarifPerAngkatan.table.jalurMasuk'))
            ->assertSee(__('epembayaranTarifPerAngkatan.table.pembayaranAwal'))
            ->assertSee(__('epembayaranTarifPerAngkatan.table.pembayaranAkhir'))
            ->assertSee(__('epembayaranTarifPerAngkatan.table.waktuKuliah'))
            ->assertSee(__('epembayaranTarifPerAngkatan.table.tarif'))
            ->assertSee(__('epembayaranTarifPerAngkatan.table.skemaCicilan'))
            ->assertSee('placeholder="Cari data..."', false)
            ->assertSee('data-tour-trigger', false)
            ->assertSee(__('tour.epembayaranTarifPerAngkatan.addTitle'))
            ->assertSee(__('epembayaranTarifPerAngkatan.add'))
            ->assertSee(route('epembayaran.tarifPerAngkatan.create'), false)
            // Menu Pengaturan -> Tarif & Potongan -> Tarif per Angkatan menaut ke halaman ini.
            ->assertSee('/epembayaran/pengaturan/tarif-per-angkatan', false)
            // Tombol Hapus massal di samping Tambah diabaikan: tidak ada tombol Hapus/checkbox mass action.
            ->assertDontSee('>Hapus<', false)
            ->assertDontSee('massDestroy', false);
    }
});

test('data dimuat 10 per batch sesuai lampiran', function () {
    $payload = $this->actingAs($this->multi)
        ->getJson('/epembayaran/pengaturan/tarif-per-angkatan/data?page=1')
        ->assertOk()
        ->json();

    expect($payload['data'])->toHaveCount(10)
        ->and($payload['meta']['total'])->toBe(10)
        ->and($payload['meta']['per_page'])->toBe(10)
        ->and($payload['meta']['current_page'])->toBe(1)
        ->and($payload['meta']['last_page'])->toBe(1)
        ->and($payload['meta']['has_more'])->toBeFalse()
        ->and($payload['data'][0]['angkatan'])->toBe('2026-Ganjil')
        ->and($payload['data'][0]['jenis_pembayaran'])->toBe('Mhs aktif 6')
        ->and($payload['data'][0]['gelombang'])->toBe('2026 Gelombang-1')
        ->and($payload['data'][0]['program_studi'])->toBe('PARIWISATA-S1')
        ->and($payload['data'][0]['jalur_masuk'])->toBe('Reguler_2026Ganjil')
        ->and($payload['data'][0]['pembayaran_awal'])->toBe('16 Dec 2026')
        ->and($payload['data'][0]['pembayaran_akhir'])->toBe('16 Dec 2026')
        ->and($payload['data'][0]['waktu_kuliah'])->toBe('Pagi')
        ->and($payload['data'][0]['tarif'])->toBe('Rp. 1.000.000')
        ->and($payload['data'][0]['skema_label'])->toBe('Tidak')
        ->and($payload['data'][3]['jalur_masuk'])->toBe('Reg_20262')
        ->and($payload['data'][9]['jalur_masuk'])->toBe('Reg26ganjil');
});

test('pencarian dan filter angkatan/jenis pembayaran menyaring data', function () {
    $names = fn (string $query) => collect(
        $this->actingAs($this->multi)
            ->getJson('/epembayaran/pengaturan/tarif-per-angkatan/data?q='.urlencode($query))
            ->assertOk()
            ->json('data')
    )->pluck('jalur_masuk')->all();

    expect($names('S1-Mandiri'))->toBe(['S1-Mandiri'])
        ->and($names('PARIWISATA'))->toHaveCount(10)
        ->and($names('tidakada'))->toBe([]);

    $byAngkatan = $this->actingAs($this->multi)
        ->getJson('/epembayaran/pengaturan/tarif-per-angkatan/data?angkatan='.urlencode('2026-Ganjil'))
        ->assertOk()
        ->json();

    expect($byAngkatan['meta']['total'])->toBe(10);

    $kosong = $this->actingAs($this->multi)
        ->getJson('/epembayaran/pengaturan/tarif-per-angkatan/data?angkatan='.urlencode('2025-Ganjil'))
        ->assertOk()
        ->json();

    expect($kosong['meta']['total'])->toBe(0);
});

test('form tambah memakai new page dengan semua section dan dapat menyimpan', function () {
    $this->actingAs($this->multi)
        ->get('/epembayaran/pengaturan/tarif-per-angkatan/create')
        ->assertOk()
        ->assertSee(__('epembayaranTarifPerAngkatan.form.createTitle'))
        ->assertSee(__('epembayaranTarifPerAngkatan.form.angkatanSection'))
        ->assertSee(__('epembayaranTarifPerAngkatan.form.programSection'))
        ->assertSee(__('epembayaranTarifPerAngkatan.form.tarifSection'))
        ->assertSee('placeholder="Masukkan Angkatan"', false)
        ->assertSee('placeholder="Masukkan Tarif"', false)
        ->assertSee('placeholder="Pilih Waktu Kuliah"', false);

    $this->actingAs($this->multi)
        ->postJson('/epembayaran/pengaturan/tarif-per-angkatan', $this->payload)
        ->assertCreated()
        ->assertJsonPath('tarif_per_angkatan.tarif', 'Rp. 1.500.000')
        ->assertJsonPath('message', __('epembayaranTarifPerAngkatan.messages.created'));

    expect(TarifPerAngkatan::count())->toBe(11)
        ->and(TarifPerAngkatan::where('angkatan', '2026-Genap')->value('tarif'))->toBe(1500000);
});

test('validasi menolak tarif negatif dan pembayaran akhir sebelum awal', function () {
    $this->actingAs($this->multi)
        ->postJson('/epembayaran/pengaturan/tarif-per-angkatan', [...$this->payload, 'tarif' => -5])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('tarif');

    $this->actingAs($this->multi)
        ->postJson('/epembayaran/pengaturan/tarif-per-angkatan', [
            ...$this->payload,
            'pembayaran_awal' => '2026-12-20',
            'pembayaran_akhir' => '2026-12-16',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('pembayaran_akhir');

    $this->actingAs($this->multi)
        ->postJson('/epembayaran/pengaturan/tarif-per-angkatan', [...$this->payload, 'waktu_kuliah' => 'Subuh'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('waktu_kuliah');

    expect(TarifPerAngkatan::count())->toBe(10);
});

test('halaman detail dan ubah tampil sebagai new page dan update tersimpan', function () {
    $tarif = TarifPerAngkatan::where('jalur_masuk', 'Reguler')->firstOrFail();

    $this->actingAs($this->multi)
        ->get('/epembayaran/pengaturan/tarif-per-angkatan/'.$tarif->id)
        ->assertOk()
        ->assertSee(__('epembayaranTarifPerAngkatan.detailTitle'))
        ->assertSee(__('epembayaranTarifPerAngkatan.form.angkatanSection'))
        ->assertSee(__('epembayaranTarifPerAngkatan.form.tarifSection'))
        ->assertSee('2026-Ganjil')
        ->assertSee('PARIWISATA-S1')
        ->assertSee('16 Dec 2026')
        ->assertSee('Rp. 1.000.000')
        ->assertSee(route('epembayaran.tarifPerAngkatan.edit', $tarif), false)
        ->assertSee(route('epembayaran.tarifPerAngkatan.index'), false);

    $this->actingAs($this->multi)
        ->get('/epembayaran/pengaturan/tarif-per-angkatan/'.$tarif->id.'/edit')
        ->assertOk()
        ->assertSee(__('epembayaranTarifPerAngkatan.form.editTitle'))
        // Nilai awal form (JSON data-initial-form) memuat jalur Reguler.
        ->assertSee('Reguler');

    $this->actingAs($this->multi)
        ->putJson('/epembayaran/pengaturan/tarif-per-angkatan/'.$tarif->id, [
            ...$this->payload,
            'jalur_masuk' => 'Reguler',
            'tarif' => 1250000,
            'skema_cicilan' => true,
        ])
        ->assertOk()
        ->assertJsonPath('message', __('epembayaranTarifPerAngkatan.messages.updated'));

    expect($tarif->refresh()->tarif)->toBe(1250000)
        ->and($tarif->skema_cicilan)->toBeTrue()
        ->and($tarif->skemaLabel())->toBe('Ya');
});

test('seeder memuat persis 10 tarif sesuai lampiran', function () {
    expect(TarifPerAngkatan::count())->toBe(10)
        ->and(TarifPerAngkatan::where('jalur_masuk', 'S1-Mandiri')->value('tarif'))->toBe(1000000)
        ->and(TarifPerAngkatan::orderBy('id')->pluck('jalur_masuk')->all())
        ->toBe([
            'Reguler_2026Ganjil', 'Reg_2026Genap', 'Reguler', 'Reg_20262', 'S1-Mandiri',
            'Reg Testing 26Ganjil', 'Jalur Tes Duplicat', 'Reguler Ganjil', 'Reguler 20251', 'Reg26ganjil',
        ]);
});

test('default kolom Program Studi dan Waktu Kuliah tersembunyi', function () {
    $js = file_get_contents(resource_path('js/components/epembayaran-tarif-per-angkatan-table.js'));

    expect($js)->toContain('program_studi: false')
        ->and($js)->toContain('waktu_kuliah: false')
        ->and($js)->toContain('angkatan: true')
        ->and($js)->toContain('jenis_pembayaran: true')
        ->and($js)->toContain('gelombang: true')
        ->and($js)->toContain('jalur_masuk: true')
        ->and($js)->toContain('pembayaran_awal: true')
        ->and($js)->toContain('pembayaran_akhir: true')
        ->and($js)->toContain('tarif: true')
        ->and($js)->toContain('skema_cicilan: true');
});
