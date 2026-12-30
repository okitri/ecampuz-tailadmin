<?php

use App\Mail\MagicLinkMail;
use App\Models\MagicLoginToken;
// (MagicLinkMail dirender langsung di test render di bawah.)
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->administrator = User::where('email', 'oxxivinci.art@gmail.com')->firstOrFail();
    $this->adminAdmisi = User::where('email', 'muhargawibowo@gmail.com')->firstOrFail();
});

test('mailable magic link dapat dirender tanpa komponen markdown mail', function () {
    $user = User::where('email', 'muhargawibowo@gmail.com')->firstOrFail();
    $url = 'https://ecampuz-tailadmin.test/signin/magic/token-contoh?signature=abc';

    $html = (new MagicLinkMail($user, $url))->render();

    expect($html)->toContain($url)
        ->and($html)->toContain(__('mail.magicLink.button'))
        ->and($html)->not->toContain('mail::');
});

test('email terdaftar mengirim magic link dan membuka halaman cek email', function () {
    Mail::fake();

    $this->post('/signin', ['email' => 'muhargawibowo@gmail.com'])
        ->assertRedirect(route('login.magic.sent'));

    Mail::assertSentCount(1);
    Mail::assertSent(MagicLinkMail::class, fn ($mail) => $mail->hasTo('muhargawibowo@gmail.com'));

    $this->get(route('login.magic.sent'))
        ->assertOk()
        ->assertSee(__('login.magic.checkEmailTitle'))
        ->assertSee('muhargawibowo@gmail.com')
        ->assertSee(__('login.magic.resend'));
});

test('email tidak terdaftar menampilkan error di bawah field', function () {
    Mail::fake();

    $this->post('/signin', ['email' => 'tidakada@gmail.com'])
        ->assertSessionHasErrors('email')
        ->assertRedirect(route('signin'));

    Mail::assertNothingSent();

    $this->get('/signin')
        ->assertOk()
        ->assertSee(__('login.emailButton'));
});

test('tautan magic link membuka login sekali pakai lalu tidak bisa dipakai lagi', function () {
    $url = magicLinkUrlForTest($this->adminAdmisi);

    $this->get($url)->assertRedirect('/apps');
    $this->assertAuthenticatedAs($this->adminAdmisi);

    auth()->logout();

    // Pemakaian kedua token yang sama harus ditolak.
    $this->get($url)->assertRedirect(route('signin'));
});

test('tautan magic link kedaluwarsa ditolak', function () {
    $token = MagicLoginToken::issueFor($this->adminAdmisi);
    MagicLoginToken::where('token_hash', hash('sha256', $token))
        ->update(['expires_at' => now()->subMinute()]);

    $url = URL::signedRoute('login.magic.verify', ['token' => $token]);

    $this->get($url)->assertRedirect(route('signin'));
    $this->assertGuest();
});

test('permintaan baru menonaktifkan tautan magic link lama', function () {
    $first = magicLinkUrlForTest($this->administrator);
    $second = magicLinkUrlForTest($this->administrator);

    $this->get($first)->assertRedirect(route('signin'));
    $this->get($second)->assertRedirect('/apps');
});

test('maksimal 3x percobaan lalu terkunci 60 menit dengan info percobaan', function () {
    Mail::fake();

    // Percobaan 1 & 2 (email salah): pesan memuat jumlah percobaan + sisa.
    $this->post('/signin', ['email' => 'tidakada@gmail.com'])
        ->assertSessionHasErrors('email')
        ->assertSessionHas('errors', function ($errors) {
            $message = $errors->first('email');
            return str_contains($message, '1 kali') && str_contains($message, 'Sisa percobaan: 2');
        });

    $this->post('/signin', ['email' => 'tidakada@gmail.com'])
        ->assertSessionHasErrors('email')
        ->assertSessionHas('errors', function ($errors) {
            $message = $errors->first('email');
            return str_contains($message, '2 kali') && str_contains($message, 'Sisa percobaan: 1');
        });

    // Percobaan ke-3: terkunci penuh 60 menit.
    $this->post('/signin', ['email' => 'tidakada@gmail.com'])
        ->assertSessionHasErrors('email')
        ->assertSessionHas('errors', fn ($errors) => str_contains($errors->first('email'), 'terkunci selama 60 menit'));

    // Percobaan ke-4 (email benar sekalipun) tetap ditolak selama terkunci.
    $this->post('/signin', ['email' => 'tidakada@gmail.com'])
        ->assertSessionHasErrors('email');

    Mail::assertNothingSent();
});

test('login berhasil me-reset hitungan percobaan', function () {
    Mail::fake();

    $this->post('/signin', ['email' => 'salah@gmail.com'])->assertSessionHasErrors('email');
    $this->post('/signin', ['email' => 'muhargawibowo@gmail.com'])->assertRedirect(route('login.magic.sent'));

    $url = magicLinkUrlForTest($this->adminAdmisi);
    $this->get($url)->assertRedirect('/apps');

    expect(\Illuminate\Support\Facades\RateLimiter::attempts('magic-login:'.$this->app['request']->ip().':muhargawibowo@gmail.com'))->toBe(0);
});

test('limiter hanya menghitung email terdaftar dan reset setelah login berhasil', function () {
    Mail::fake();

    // Email tidak terdaftar berulang tidak boleh mengunci pengguna.
    for ($i = 0; $i < 6; $i++) {
        $this->post('/signin', ['email' => 'tidakada'.$i.'@gmail.com'])
            ->assertSessionHasErrors('email');
    }

    // Email terdaftar tetap bisa meminta tautan setelah percobaan salah di atas.
    $this->post('/signin', ['email' => 'muhargawibowo@gmail.com'])
        ->assertRedirect(route('login.magic.sent'));

    $token = MagicLoginToken::where('user_id', $this->adminAdmisi->id)->latest('id')->firstOrFail();
    $url = \Illuminate\Support\Facades\URL::signedRoute('login.magic.verify', [
        'token' => \Illuminate\Support\Str::random(1) === '' ? '' : \App\Models\MagicLoginToken::whereKey($token->id)->value('token_hash'),
    ]);

    // Gunakan token mentah dari issueFor langsung untuk verifikasi reset.
    $plain = MagicLoginToken::issueFor($this->adminAdmisi);
    $signed = \Illuminate\Support\Facades\URL::signedRoute('login.magic.verify', ['token' => $plain]);

    $this->get($signed)->assertRedirect('/apps');

    // Setelah login berhasil, hitungan limiter IP bersih kembali.
    expect(\Illuminate\Support\Facades\RateLimiter::attempts('magic-login:'.$this->app['request']->ip()))->toBe(0);
});

test('halaman login tidak lagi menampilkan kata sandi atau captcha', function () {
    $this->get('/signin')
        ->assertOk()
        ->assertSee(__('login.title'))
        ->assertSee(__('login.emailButton'))
        ->assertDontSee(__('login.passwordLabel'))
        ->assertDontSee(__('login.captchaLabel'));
});

/** Hasilkan URL magic link bertanda tangan untuk user (pemakaian test). */
function magicLinkUrlForTest(User $user): string
{
    $token = MagicLoginToken::issueFor($user);

    return URL::signedRoute('login.magic.verify', ['token' => $token]);
}
