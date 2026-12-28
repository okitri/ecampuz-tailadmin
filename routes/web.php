<?php

use App\Http\Controllers\AppsController;
use App\Http\Controllers\EportalController;
use App\Http\Controllers\EspmiController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProgramStudiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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
Route::middleware('auth')->prefix('eadmisi')->group(function () {
    Route::get('/program-studi', [ProgramStudiController::class, 'index'])->name('program-studi.index');
    Route::get('/program-studi/data', [ProgramStudiController::class, 'data'])->name('program-studi.data');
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

// authentication pages
$makeCaptcha = function () {
    $a = random_int(1, 9);
    $b = random_int(1, 9);
    session([
        'captcha_answer' => $a * $b,
        'captcha_expires_at' => now()->addSeconds(30)->timestamp,
    ]);

    return ['a' => $a, 'b' => $b, 'expiresIn' => 30];
};

Route::get('/signin', function () use ($makeCaptcha) {
    return view('pages.auth.signin', ['title' => 'Masuk', 'captcha' => $makeCaptcha()]);
})->name('signin');

Route::get('/captcha', function () use ($makeCaptcha) {
    return response()->json($makeCaptcha());
})->name('captcha.refresh');

Route::post('/signin', function (Request $request) {
    $answer = session('captcha_answer');
    $captchaOk = $answer !== null
        && (int) $request->input('captcha') === (int) $answer
        && now()->timestamp <= (int) session('captcha_expires_at', 0);
    session()->forget(['captcha_answer', 'captcha_expires_at']);

    if (! $captchaOk) {
        return redirect()->route('signin')
            ->withInput($request->only('email'))
            ->with('loginError', __('login.captchaError'));
    }

    if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
        return redirect()->route('signin')
            ->withInput($request->only('email'))
            ->with('loginError', __('login.credentialsError'));
    }

    $request->session()->regenerate();

    // Login berbasis role: tujuan ditentukan role akun (lihat User::homePath).
    $user = Auth::user();
    $target = $user->homePath();

    // Dashboard sesuai role selalu menang atas intended URL (mis. guest
    // membuka /dashboard lalu login sebagai calon tidak boleh nyasar ke 403).
    $intended = $request->session()->pull('url.intended');
    $intendedPath = $intended ? (parse_url($intended, PHP_URL_PATH) ?: $intended) : null;
    $target = $intendedPath && str_starts_with($intendedPath, $target) ? $intendedPath : $target;

    $response = redirect($target);

    if ($user->role === 'calon-mahasiswa') {
        $biodata = $user->biodata;
        if (! $biodata?->completed_at && ! $biodata?->skipped_at) {
            $response->with('success', __('login.successToast'));
        }
    }

    return $response;
})->name('login.attempt');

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
