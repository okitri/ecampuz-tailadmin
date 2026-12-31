<?php

use App\Models\Mahasiswa;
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
    $this->get('/epembayaran/akademik/mahasiswa')->assertRedirect(route('signin'));
    $this->getJson('/epembayaran/akademik/mahasiswa/data')->assertStatus(401);

    $this->actingAs($this->calon)->get('/epembayaran/akademik/mahasiswa')->assertForbidden();
    $this->actingAs($this->calon)->getJson('/epembayaran/akademik/mahasiswa/data')->assertForbidden();
    // Role `admin` lama hanya berakses eAdmisi.
    $this->actingAs($this->admin)->get('/epembayaran/akademik/mahasiswa')->assertForbidden();
});

test('administrator dan admin admisi dapat membuka halaman mahasiswa read-only', function () {
    foreach ([$this->administrator, $this->multi] as $user) {
        $this->actingAs($user)
            ->get('/epembayaran/akademik/mahasiswa')
            ->assertOk()
            ->assertSee(__('epembayaranMahasiswa.title'))
            ->assertSee(__('epembayaranMahasiswa.table.nim'))
            ->assertSee(__('epembayaranMahasiswa.table.testNo'))
            ->assertSee(__('epembayaranMahasiswa.table.regNo'))
            ->assertSee(__('epembayaranMahasiswa.table.name'))
            ->assertSee(__('epembayaranMahasiswa.table.programStudi'))
            ->assertSee(__('epembayaranMahasiswa.table.entry'))
            ->assertSee(__('epembayaranMahasiswa.table.waktuKuliah'))
            ->assertSee(__('epembayaranMahasiswa.table.ukt'))
            ->assertSee('placeholder="Cari data..."', false)
            ->assertSee('data-tour-trigger', false)
            ->assertSee('data-tour-step', false)
            ->assertSee(__('tour.epembayaranMahasiswa.headerTitle'))
            ->assertSee(__('tour.epembayaranMahasiswa.toolbarTitle'))
            ->assertSee(__('tour.epembayaranMahasiswa.tableTitle'))
            // Menu Akademik -> Mahasiswa menaut ke halaman ini.
            ->assertSee('/epembayaran/akademik/mahasiswa', false)
            // Detail memakai new page (bukan modal): template URL show ada di wrapper.
            ->assertSee('/epembayaran/akademik/mahasiswa/__ID__', false)
            ->assertDontSee('openDetail', false)
            // Read-only: tidak ada tombol tambah / form / mass delete.
            ->assertDontSee('epembayaranMahasiswa.add')
            ->assertDontSee(__('programStudi.add'));
    }
});

test('data dimuat 10 per batch sesuai lampiran', function () {
    $payload = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/mahasiswa/data?page=1')
        ->assertOk()
        ->json();

    expect($payload['data'])->toHaveCount(10)
        ->and($payload['meta']['total'])->toBe(10)
        ->and($payload['meta']['per_page'])->toBe(10)
        ->and($payload['meta']['current_page'])->toBe(1)
        ->and($payload['meta']['last_page'])->toBe(1)
        ->and($payload['meta']['has_more'])->toBeFalse()
        ->and($payload['data'][0]['nama'])->toBe('MUHAMMAD RIZKI RAMADHAN')
        ->and($payload['data'][0]['nim'])->toBe('268558888')
        ->and($payload['data'][0]['no_tes'])->toBe('20267777')
        ->and($payload['data'][0]['no_pendaftaran'])->toBeNull()
        ->and($payload['data'][0]['status_label'])->toBe(__('epembayaranMahasiswa.status.active'))
        ->and($payload['data'][0]['periode'])->toBe('Ganjil 2026')
        ->and($payload['data'][0]['fakultas'])->toBe('FAKULTAS AGAMA ISLAM')
        ->and($payload['data'][1]['nama'])->toBe('DEWI LESTARI')
        ->and($payload['data'][1]['nim'])->toBeNull()
        ->and($payload['data'][1]['program_studi'])->toBeNull()
        ->and($payload['data'][1]['status_label'])->toBe(__('epembayaranMahasiswa.status.calon'))
        ->and($payload['data'][4]['nama'])->toBe('NADYA PUTRI ANANDA')
        ->and($payload['data'][4]['no_pendaftaran'])->toBe('26170002')
        ->and($payload['data'][4]['jalur'])->toBe('Reg26ganjil')
        ->and($payload['data'][9]['nama'])->toBe('YUSUF HAKIM NUGROHO');
});

test('pencarian cocok berdasarkan NIM, no tes, no pendaftaran, nama, dan program studi', function () {
    $names = fn (string $query) => collect(
        $this->actingAs($this->multi)
            ->getJson('/epembayaran/akademik/mahasiswa/data?q='.urlencode($query))
            ->assertOk()
            ->json('data')
    )->pluck('nama')->all();

    expect($names('QA9990001'))->toBe(['BIMO ADITYA PRATAMA'])
        ->and($names('26170018'))->toBe(['INDAH PERMATA SARI'])
        ->and($names('AZZAHRA'))->toBe(['AZZAHRA PUTRI'])
        ->and($names('PENDIDIKAN AGAMA ISLAM'))->toBe(['MUHAMMAD RIZKI RAMADHAN', 'NURUL HIDAYAH']);
});

test('filter status dan periode menyaring data', function () {
    $aktif = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/mahasiswa/data?status=aktif')
        ->assertOk()
        ->json();

    expect(collect($aktif['data'])->pluck('nama')->all())
        ->toBe(['MUHAMMAD RIZKI RAMADHAN', 'BIMO ADITYA PRATAMA'])
        ->and($aktif['meta']['total'])->toBe(2);

    $ganjil = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/mahasiswa/data?periode='.urlencode('Ganjil 2026'))
        ->assertOk()
        ->json();

    expect($ganjil['meta']['total'])->toBe(8);
});

test('pengurutan nama dan ekspor semua data terfilter', function () {
    $sorted = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/mahasiswa/data?sort=nama&direction=asc')
        ->assertOk()
        ->json('data');

    expect($sorted[0]['nama'])->toBe('AZZAHRA PUTRI');

    $all = $this->actingAs($this->multi)
        ->getJson('/epembayaran/akademik/mahasiswa/data?per_page=all&status=calon')
        ->assertOk()
        ->json();

    expect($all['data'])->toHaveCount(8)
        ->and($all['meta']['total'])->toBe(8);
});

test('seeder memuat 10 mahasiswa dengan nama realistis', function () {
    expect(Mahasiswa::count())->toBe(10)
        ->and(Mahasiswa::where('nama', 'YUSUF HAKIM NUGROHO')->value('no_tes'))->toBe('26170062')
        ->and(Mahasiswa::where('nama', 'BINCAAA')->doesntExist())
        ->and(Mahasiswa::where('status', 'aktif')->count())->toBe(2);
});

test('halaman detail mahasiswa tampil sebagai new page per section', function () {
    $bimo = Mahasiswa::where('nim', 'QA9990001')->firstOrFail();
    $dewi = Mahasiswa::where('nama', 'DEWI LESTARI')->firstOrFail();

    $this->actingAs($this->multi)
        ->get('/epembayaran/akademik/mahasiswa/'.$bimo->id)
        ->assertOk()
        ->assertSee(__('epembayaranMahasiswa.detailTitle'))
        ->assertSee('BIMO ADITYA PRATAMA')
        ->assertSee('QA9990001')
        ->assertSee('2026P10003')
        ->assertSee(__('epembayaranMahasiswa.detailSectionIdentity'))
        ->assertSee(__('epembayaranMahasiswa.table.programStudi'))
        ->assertSee(__('epembayaranMahasiswa.detailSectionEntry'))
        ->assertSee(__('epembayaranMahasiswa.table.level'))
        ->assertSee(__('epembayaranMahasiswa.table.faculty'))
        ->assertSee('TEKNIK INFORMATIKA')
        ->assertSee('Gelombang - I')
        ->assertSee('UKT 1')
        ->assertSee(route('epembayaran.mahasiswa.index'), false)
        // Read-only: tidak ada tombol Ubah persis di halaman detail
        // (menu sidebar memang punya item "Ubah Tagihan Kolektif" dst.).
        ->assertDontSee('>Ubah<', false);

    // Calon tanpa program studi: nilai kosong tampil strip panjang.
    $this->actingAs($this->administrator)
        ->get('/epembayaran/akademik/mahasiswa/'.$dewi->id)
        ->assertOk()
        ->assertSee('DEWI LESTARI')
        ->assertSee('—');
});

test('halaman detail tertutup untuk guest dan role tanpa akses epembayaran', function () {
    $mahasiswa = Mahasiswa::firstOrFail();

    $this->get('/epembayaran/akademik/mahasiswa/'.$mahasiswa->id)->assertRedirect(route('signin'));
    $this->actingAs($this->calon)->get('/epembayaran/akademik/mahasiswa/'.$mahasiswa->id)->assertForbidden();
    $this->actingAs($this->admin)->get('/epembayaran/akademik/mahasiswa/'.$mahasiswa->id)->assertForbidden();
    $this->actingAs($this->multi)->get('/epembayaran/akademik/mahasiswa/999999')->assertNotFound();
});

test('default kolom tampil mengikuti menu Kolom bawaan', function () {
    $js = file_get_contents(resource_path('js/components/epembayaran-mahasiswa-table.js'));

    expect($js)->toContain('nim: true')
        ->and($js)->toContain('no_tes: false')
        ->and($js)->toContain('no_pendaftaran: false')
        ->and($js)->toContain('nama: true')
        ->and($js)->toContain('program_studi: true')
        ->and($js)->toContain('gelombang: true')
        ->and($js)->toContain('waktu_kuliah: false')
        ->and($js)->toContain('ukt: true');
});
