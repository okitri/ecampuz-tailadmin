<?php

namespace App\Http\Controllers;

use App\Mail\MagicLinkMail;
use App\Models\MagicLoginToken;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/**
 * Login magic link (tanpa kata sandi & captcha): user memasukkan email,
 * sistem mengirim tautan sekali pakai (15 menit) ke email tersebut.
 * Email yang tidak terdaftar menampilkan error di bawah field email
 * (sesuai desain "Email not registered").
 */
class MagicLoginController extends Controller
{
    /** Maksimum percobaan masuk sebelum terkunci. */
    private const MAX_ATTEMPTS = 3;

    /** Lama penguncian setelah percobaan habis (detik = 60 menit). */
    private const LOCKOUT_SECONDS = 3600;

    public function showForm(): View
    {
        return view('pages.auth.signin', ['title' => __('login.title')]);
    }

    /** Kunci limiter per IP + email yang diminta. */
    private function limiterKey(Request $request, string $email): string
    {
        return 'magic-login:'.$request->ip().':'.mb_strtolower($email);
    }

    /** Pesan error percobaan: sudah mencoba n×, sisa kesempatan m×, atau terkunci 60 menit. */
    private function attemptsMessage(int $attempted): string
    {
        if ($attempted >= self::MAX_ATTEMPTS) {
            return __('login.magic.lockedOut', ['attempts' => self::MAX_ATTEMPTS, 'minutes' => (int) (self::LOCKOUT_SECONDS / 60)]);
        }

        return __('login.magic.attemptsLeft', [
            'attempted' => $attempted,
            'remaining' => self::MAX_ATTEMPTS - $attempted,
        ]);
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = mb_strtolower(trim($validated['email']));
        $key = $this->limiterKey($request, $email);

        // Sudah mencapai batas: kunci penuh 60 menit (tanpa menambah hit).
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            return redirect()->route('signin')
                ->withInput($request->only('email'))
                ->withErrors(['email' => $this->attemptsMessage(self::MAX_ATTEMPTS)]);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            // Setiap percobaan gagal dihitung dan diinformasikan ke user.
            $attempts = RateLimiter::hit($key, self::LOCKOUT_SECONDS);

            return redirect()->route('signin')
                ->withInput($request->only('email'))
                ->withErrors(['email' => $attempts >= self::MAX_ATTEMPTS
                    ? $this->attemptsMessage($attempts)
                    : __('login.magic.emailNotFound').' '.$this->attemptsMessage($attempts)]);
        }

        // Percobaan sah juga dihitung: 3 tautan terkirim = batas.
        // Tautan ke-3 tetap dikirim di bawah; percobaan berikutnya terkunci.
        $attempts = RateLimiter::hit($key, self::LOCKOUT_SECONDS);
        session(['magic_login_attempts' => $attempts]);

        $token = MagicLoginToken::issueFor($user);

        // Tautan bertanda tangan — wajib cocok dengan middleware `signed`
        // di route verifikasi; token polos tanpa signature akan 403.
        $url = URL::signedRoute('login.magic.verify', ['token' => $token]);

        try {
            Mail::to($user->email)->send(new MagicLinkMail($user, $url));
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('signin')
                ->withInput($request->only('email'))
                ->withErrors(['email' => __('login.magic.sendFailed')]);
        }

        session(['magic_login_email' => $user->email]);

        return redirect()->route('login.magic.sent');
    }

    public function showSent(Request $request): View|RedirectResponse
    {
        $email = session('magic_login_email');

        if (! $email) {
            return redirect()->route('signin');
        }

        return view('pages.auth.magic-sent', [
            'title' => __('login.magic.checkEmailTitle'),
            'email' => $email,
        ]);
    }

    public function verify(Request $request, string $token): RedirectResponse
    {
        $record = MagicLoginToken::query()
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if (! $record || ! $request->hasValidSignature() || ! $record->isUsable()) {
            return redirect()->route('signin')
                ->withErrors(['email' => __('login.magic.linkInvalid')]);
        }

        $user = $record->user;

        if (! $record->consume()) {
            return redirect()->route('signin')
                ->withErrors(['email' => __('login.magic.linkInvalid')]);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();
        session()->forget('magic_login_email');
        session()->forget('magic_login_attempts');

        // Login berhasil: bersihkan hitungan limiter kombinasi IP + email ini
        // dan kunci lama berbasis IP agar pengguna sah tidak terkunci
        // oleh percobaannya sendiri di masa mendatang.
        RateLimiter::clear($this->limiterKey($request, $user->email));
        RateLimiter::clear('magic-login:'.$request->ip());

        $target = $user->homePath();

        // Tujuan sesuai role selalu menang atas intended URL lama.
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
    }
}
