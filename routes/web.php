<?php

use App\Http\Controllers\AppsController;
use App\Http\Controllers\EpembayaranController;
use App\Http\Controllers\EportalController;
use App\Http\Controllers\EspmiController;
use App\Http\Controllers\EpembayaranProgramStudiController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\JenjangController;
use App\Http\Controllers\MagicLoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TarifPerAngkatanController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProgramStudiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// dashboard pages
Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('signin');
    }

    // Beranda ditentukan role: multi-modul -> pemilih modul, calon -> dashboard
    // calon, admin -> dashboard eAdmisi.
    return redirect(Auth::user()->homePath());
})->name('home');

Route::get('/eadmisi/dashboard', function () {
    abort_unless(Auth::user()->isEadmisiAdmin(), 403);

    return view('pages.dashboard.index', ['title' => 'Dashboard']);
})->middleware('auth')->name('dashboard');

// Pemilih modul setelah login (App Showcase) — khusus role multi-modul.
Route::get('/apps', [AppsController::class, 'index'])->middleware('auth')->name('apps.index');

// Dashboard modul ePortal — khusus role dengan akses modul eportal.
Route::get('/eportal/dashboard', [EportalController::class, 'dashboard'])->middleware('auth')->name('eportal.dashboard');

// Dashboard modul eSPMI — khusus role dengan akses modul espmi (administrator).
Route::get('/espmi/dashboard', [EspmiController::class, 'dashboard'])->middleware('auth')->name('espmi.dashboard');

// Dashboard modul ePembayaran — khusus role dengan akses modul epembayaran.
Route::get('/epembayaran/dashboard', [EpembayaranController::class, 'dashboard'])->middleware('auth')->name('epembayaran.dashboard');

// Master Data ePembayaran — Akademik: Mahasiswa (read-only, data ditarik dari eAdmisi).
Route::middleware('auth')->prefix('epembayaran')->group(function () {
    Route::get('/akademik/mahasiswa', [MahasiswaController::class, 'index'])->name('epembayaran.mahasiswa.index');
    // Route data harus sebelum /{mahasiswa} agar tidak tertangkap sebagai id.
    Route::get('/akademik/mahasiswa/data', [MahasiswaController::class, 'data'])->name('epembayaran.mahasiswa.data');
    Route::get('/akademik/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show'])->name('epembayaran.mahasiswa.show');
    Route::get('/akademik/fakultas', [FakultasController::class, 'index'])->name('epembayaran.fakultas.index');
    Route::get('/akademik/fakultas/data', [FakultasController::class, 'data'])->name('epembayaran.fakultas.data');
    Route::get('/akademik/program-studi', [EpembayaranProgramStudiController::class, 'index'])->name('epembayaran.programStudi.index');
    Route::get('/akademik/program-studi/data', [EpembayaranProgramStudiController::class, 'data'])->name('epembayaran.programStudi.data');
    Route::get('/akademik/jenjang', [JenjangController::class, 'index'])->name('epembayaran.jenjang.index');
    Route::get('/akademik/jenjang/data', [JenjangController::class, 'data'])->name('epembayaran.jenjang.data');
    // Pengaturan -> Tarif & Potongan -> Tarif per Angkatan (form kompleks: new page).
    // Route data/create harus sebelum /{tarifPerAngkatan} agar tidak tertangkap sebagai id.
    Route::get('/pengaturan/tarif-per-angkatan', [TarifPerAngkatanController::class, 'index'])->name('epembayaran.tarifPerAngkatan.index');
    Route::get('/pengaturan/tarif-per-angkatan/create', [TarifPerAngkatanController::class, 'create'])->name('epembayaran.tarifPerAngkatan.create');
    Route::get('/pengaturan/tarif-per-angkatan/data', [TarifPerAngkatanController::class, 'data'])->name('epembayaran.tarifPerAngkatan.data');
    Route::post('/pengaturan/tarif-per-angkatan', [TarifPerAngkatanController::class, 'store'])->name('epembayaran.tarifPerAngkatan.store');
    Route::get('/pengaturan/tarif-per-angkatan/{tarifPerAngkatan}', [TarifPerAngkatanController::class, 'show'])->name('epembayaran.tarifPerAngkatan.show');
    Route::get('/pengaturan/tarif-per-angkatan/{tarifPerAngkatan}/edit', [TarifPerAngkatanController::class, 'edit'])->name('epembayaran.tarifPerAngkatan.edit');
    Route::put('/pengaturan/tarif-per-angkatan/{tarifPerAngkatan}', [TarifPerAngkatanController::class, 'update'])->name('epembayaran.tarifPerAngkatan.update');
});

// Modul eAdmisi — setiap modul punya prefix path/folder sendiri (/eadmisi/...).
// Data Master eAdmisi (admin) — Periode dengan tabel infinite scroll (10 data/batch).
Route::middleware('auth')->prefix('eadmisi')->group(function () {
    Route::get('/periode', [PeriodeController::class, 'index'])->name('periode.index');
    Route::get('/periode/data', [PeriodeController::class, 'data'])->name('periode.data');
    Route::post('/periode', [PeriodeController::class, 'store'])->name('periode.store');
    Route::post('/periode/mass-delete', [PeriodeController::class, 'massDestroy'])->name('periode.massDestroy');
    Route::post('/periode/{periode}/activate', [PeriodeController::class, 'activate'])->name('periode.activate');
    Route::put('/periode/{periode}', [PeriodeController::class, 'update'])->name('periode.update');
    Route::delete('/periode/{periode}', [PeriodeController::class, 'destroy'])->name('periode.destroy');
});

// Data Master eAdmisi (admin) — Program Studi dengan tabel infinite scroll.
// Form tambah/ubah memakai new page (Form Complexity-Based Pattern, design-rules.md §4).
Route::middleware('auth')->prefix('eadmisi')->group(function () {
    Route::get('/program-studi', [ProgramStudiController::class, 'index'])->name('program-studi.index');
    Route::get('/program-studi/create', [ProgramStudiController::class, 'create'])->name('program-studi.create');
    // Route data harus sebelum /{programStudi} agar tidak tertangkap sebagai id.
    Route::get('/program-studi/data', [ProgramStudiController::class, 'data'])->name('program-studi.data');
    Route::get('/program-studi/{programStudi}', [ProgramStudiController::class, 'show'])->name('program-studi.show');
    Route::get('/program-studi/{programStudi}/edit', [ProgramStudiController::class, 'edit'])->name('program-studi.edit');
    Route::post('/program-studi', [ProgramStudiController::class, 'store'])->name('program-studi.store');
    Route::post('/program-studi/mass-delete', [ProgramStudiController::class, 'massDestroy'])->name('program-studi.massDestroy');
    Route::put('/program-studi/{programStudi}', [ProgramStudiController::class, 'update'])->name('program-studi.update');
    Route::delete('/program-studi/{programStudi}', [ProgramStudiController::class, 'destroy'])->name('program-studi.destroy');
});

// Calon mahasiswa (eAdmisi) — dashboard khusus per role.
$ensureCalon = function () {
    abort_unless(Auth::user()?->role === 'calon-mahasiswa', 403);
};

Route::get('/calon/dashboard', function () use ($ensureCalon) {
    $ensureCalon();
    $biodata = Auth::user()->biodata;

    return view('pages.dashboard.calon', [
        'title' => 'Dashboard',
        'biodata' => $biodata,
        'showBiodataModal' => ! $biodata?->completed_at && ! $biodata?->skipped_at,
    ]);
})->middleware('auth')->name('calon.dashboard');

Route::post('/calon/biodata', function (Request $request) use ($ensureCalon) {
    $ensureCalon();

    $validated = $request->validate([
        'nama_lengkap' => ['required', 'string', 'max:255'],
        'jenis_kelamin' => ['required', 'in:L,P'],
        'no_hp' => ['required', 'string', 'max:20'],
        'provinsi' => ['required', 'string', 'max:255'],
        'kabupaten_kota' => ['required', 'string', 'max:255'],
    ]);

    Auth::user()->biodata()->updateOrCreate(
        ['user_id' => Auth::id()],
        [...$validated, 'completed_at' => now(), 'skipped_at' => null]
    );

    return redirect()->route('calon.dashboard')->with('success', __('biodata.saved'));
})->middleware('auth')->name('calon.biodata.store');

Route::post('/calon/biodata/skip', function () use ($ensureCalon) {
    $ensureCalon();

    Auth::user()->biodata()->updateOrCreate(
        ['user_id' => Auth::id()],
        ['skipped_at' => now()]
    );

    return redirect()->route('calon.dashboard')->with('biodataSkipped', true);
})->middleware('auth')->name('calon.biodata.skip');

Route::get('/ecommerce', function () {
    return view('pages.dashboard.ecommerce', ['title' => 'E-commerce Dashboard']);
})->name('ecommerce');

// calendar pages
Route::get('/calendar', function () {
    return view('pages.calendar', ['title' => 'Calendar']);
})->name('calendar');

// profile pages
Route::get('/profile', function () {
    return view('pages.profile', ['title' => 'Profile']);
})->name('profile');

// Pengaturan (hanya Pengaturan Preferensi — terpisah dari Profil).
Route::get('/settings', function () {
    return view('pages.settings', ['title' => __('userDropdown.accountSettings')]);
})->name('settings');

// form pages
Route::get('/form-elements', function () {
    return view('pages.forms.form-elements', ['title' => 'Form Elements']);
})->name('form-elements');

// tables pages
Route::get('/basic-tables', function () {
    return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
})->name('basic-tables');

// pages
Route::get('/blank', function () {
    return view('pages.pages.blank', ['title' => 'Blank']);
})->name('blank');

// error pages
Route::get('/error-404', function () {
    return view('pages.errors.error-404', ['title' => 'Error 404']);
})->name('error-404');

// chart pages
Route::get('/line-chart', function () {
    return view('pages.chart.line-chart', ['title' => 'Line Chart']);
})->name('line-chart');

Route::get('/bar-chart', function () {
    return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
})->name('bar-chart');

// authentication pages — login magic link (tanpa kata sandi & captcha).
Route::get('/signin', [MagicLoginController::class, 'showForm'])->name('signin');
Route::post('/signin', [MagicLoginController::class, 'sendLink'])->name('login.attempt');
Route::get('/signin/check-email', [MagicLoginController::class, 'showSent'])->name('login.magic.sent');
Route::get('/signin/magic/{token}', [MagicLoginController::class, 'verify'])
    ->middleware('signed')
    ->name('login.magic.verify');

Route::get('/signup', function () {
    return view('pages.auth.signup', ['title' => 'Sign Up']);
})->name('signup');

// Ganti peran aktif — satu user bisa memiliki lebih dari satu role (menu Ubah Peran).
Route::post('/switch-role', [RoleController::class, 'switch'])->middleware('auth')->name('role.switch');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('signin');
})->name('logout');

// ui elements pages
Route::get('/alerts', function () {
    return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
})->name('alerts');

Route::get('/avatars', function () {
    return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
})->name('avatars');

Route::get('/badge', function () {
    return view('pages.ui-elements.badge', ['title' => 'Badges']);
})->name('badge');

Route::get('/buttons', function () {
    return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
})->name('buttons');

Route::get('/images', function () {
    return view('pages.ui-elements.images', ['title' => 'Images']);
})->name('images');

Route::get('/videos', function () {
    return view('pages.ui-elements.videos', ['title' => 'Videos']);
})->name('videos');

// legacy URLs
Route::redirect('/badges', '/badge');

Route::get('/api/search', function () {
    $query = trim((string) request()->query('q', ''));
    $user = auth()->user();
    $results = [];

    if (! $user || $query === '') {
        return response()->json(['results' => $results]);
    }

    $needle = Str::lower($query);

    // Search menu & submenu sesuai role/modul aktif.
    $module = request()->query('module');
    $menuGroups = \App\Helpers\MenuHelper::getMenuGroups($user->activeRole(), is_string($module) ? $module : null);
    foreach ($menuGroups as $group) {
        foreach (($group['items'] ?? []) as $item) {
            $label = __($item['name'] ?? '');
            if ($label !== '' && Str::contains(Str::lower($label), $needle)) {
                $results[] = [
                    'id' => uniqid('menu-'),
                    'type' => 'menu',
                    'type_label' => __('search.type.menu'),
                    'label' => $label,
                    'path' => $item['path'] ?? '#',
                ];
            }
            foreach (($item['subItems'] ?? []) as $sub) {
                $subLabel = __($sub['name'] ?? '');
                if ($subLabel !== '' && Str::contains(Str::lower($subLabel), $needle)) {
                    $results[] = [
                        'id' => uniqid('sub-'),
                        'type' => 'submenu',
                        'type_label' => __('search.type.submenu'),
                        'label' => $subLabel,
                        'path' => $sub['path'] ?? '#',
                    ];
                }
            }
        }
    }

    // Search data — cari nama/kode relevan, tampilkan sebagai hasil "Data".
    $dataSearches = [
        ['model' => \App\Models\Mahasiswa::class, 'columns' => ['nama', 'nim', 'no_pendaftaran'], 'label' => 'Mahasiswa', 'route' => 'epembayaran.mahasiswa.index'],
        ['model' => \App\Models\ProgramStudi::class, 'columns' => ['nama', 'kode'], 'label' => 'Program Studi', 'route' => 'program-studi.index'],
        ['model' => \App\Models\Fakultas::class, 'columns' => ['nama', 'kode'], 'label' => 'Fakultas', 'route' => 'epembayaran.fakultas.index'],
        ['model' => \App\Models\Jenjang::class, 'columns' => ['nama', 'kode'], 'label' => 'Jenjang', 'route' => 'epembayaran.jenjang.index'],
        ['model' => \App\Models\EpembayaranProgramStudi::class, 'columns' => ['nama', 'kode', 'fakultas'], 'label' => 'Program Studi (ePembayaran)', 'route' => 'epembayaran.programStudi.index'],
        ['model' => \App\Models\Periode::class, 'columns' => ['tahun_akademik', 'semester'], 'label' => 'Periode', 'route' => 'periode.index'],
        ['model' => \App\Models\TarifPerAngkatan::class, 'columns' => ['angkatan', 'program_studi', 'jenis_pembayaran'], 'label' => 'Tarif Per Angkatan', 'route' => 'epembayaran.tarifPerAngkatan.index'],
    ];

    foreach ($dataSearches as $ds) {
        try {
            $model = $ds['model'];
            $matches = $model::query()
                ->where(function ($q) use ($ds, $needle) {
                    foreach ($ds['columns'] as $col) {
                        $q->orWhere($col, 'like', '%' . $needle . '%');
                    }
                })
                ->limit(3)
                ->get();

            foreach ($matches as $row) {
                $display = collect($ds['columns'])
                    ->map(fn ($c) => $row->{$c})
                    ->filter()
                    ->first();

                $results[] = [
                    'id' => uniqid('data-'),
                    'type' => 'data',
                    'type_label' => __('search.type.data'),
                    'label' => ($display ?: $ds['label']) . ' — ' . $ds['label'],
                    'path' => route($ds['route']),
                ];
            }
        } catch (\Throwable $e) {
            // Tabel/model belum tersedia — abaikan.
        }
    }

    return response()->json(['results' => array_slice($results, 0, 15)]);
})->middleware('auth');
