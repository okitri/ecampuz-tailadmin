{{--
    Login card — form only, sesuai desain "Login _ Form Only":
    tenant, judul Masuk + subtitle, Email, Kata Sandi (+ Lupa kata sandi?,
    toggle lihat), Captcha* (soal, tombol refresh bulat, bar sisa waktu,
    jawaban), tombol Masuk brand. Tanpa Google, tanpa divider ATAU, tanpa
    state dua tahap, dan tanpa link daftar — form langsung tampil.
    Captcha matematika berwaktu 30 detik (bar = sisa waktu; soal reload
    otomatis via GET /captcha saat waktu habis), diverifikasi server-side
    bersama kredensial Auth di route login.attempt.
--}}
@props([
    'captcha' => ['a' => 2, 'b' => 4],
])
<div class="flex w-full max-w-[400px] flex-col items-center"
    x-data="{
        showPassword: false,
        captchaA: {{ $captcha['a'] ?? 2 }},
        captchaB: {{ $captcha['b'] ?? 4 }},
        captchaAnswer: '',
        captchaTime: 30,
        captchaTotal: 30,
        timer: null,
        init() { this.startTimer(); },
        startTimer() {
            if (this.timer) return;
            this.timer = setInterval(() => {
                this.captchaTime--;
                if (this.captchaTime <= 0) this.refreshCaptcha();
            }, 1000);
        },
        refreshCaptcha() {
            fetch('{{ route('captcha.refresh') }}', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then((r) => r.json())
                .then((d) => {
                    this.captchaA = d.a;
                    this.captchaB = d.b;
                    this.captchaTime = d.expiresIn;
                    this.captchaTotal = d.expiresIn;
                    this.captchaAnswer = '';
                })
                .catch(() => {});
        },
    }">

    <div class="w-full rounded-2xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-gray-800">
        <div class="px-6 pt-6 sm:px-8 sm:pt-8">
            {{-- Tenant --}}
            <div class="flex items-center justify-center gap-2.5">
                <img src="/assets/images/logo/logo-ski.png" alt="{{ __('login.tenantShort') }}" width="28" height="40" class="h-6 w-auto shrink-0 rounded-md object-cover" />
                <span class="text-sm font-semibold tracking-wide text-gray-800 dark:text-white/90">{{ __('login.tenantName') }}</span>
            </div>
        </div>

        <div class="mx-6 mt-5 border-b border-gray-100 sm:mx-8 dark:border-gray-700"></div>

        <div class="px-6 py-6 sm:px-8 sm:py-7">
            <div class="mb-6 text-center">
                <h1 class="text-theme-xl font-medium text-gray-900 dark:text-white/90">{{ __('login.title') }}</h1>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ __('login.subtitle') }}</p>
            </div>

            @if (session('loginError'))
                <div class="mb-5 flex gap-2.5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400" role="alert">
                    <x-svg.octagon-alert class="mt-0.5 size-4.5 shrink-0" />
                    <span>{{ session('loginError') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="space-y-5">
                    <div>
                        <x-ui.label for="email" class="mb-2">{{ __('login.emailLabel') }}</x-ui.label>
                        <x-ui.input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" placeholder="{{ __('login.emailPlaceholder') }}" />
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <x-ui.label for="password">{{ __('login.passwordLabel') }}</x-ui.label>
                            <a href="/reset-password" class="text-sm text-gray-900 transition-colors hover:text-brand-600 dark:text-white/90 dark:hover:text-brand-400">
                                {{ __('login.forgotPassword') }}
                            </a>
                        </div>
                        <div class="relative">
                            <x-ui.input id="password" name="password" x-bind:type="showPassword ? 'text' : 'password'" required autocomplete="current-password" placeholder="{{ __('login.passwordPlaceholder') }}" class="pe-11" />
                            <button type="button" @click="showPassword = !showPassword" aria-label="{{ __('login.passwordLabel') }}"
                                class="absolute top-1/2 end-3 -translate-y-1/2 cursor-pointer text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                                <x-svg.eye-close x-show="!showPassword" class="size-5" />
                                <x-svg.eye x-show="showPassword" x-cloak class="size-5" />
                            </button>
                        </div>
                    </div>

                    <div>
                        <x-ui.label for="captcha" class="mb-2">{{ __('login.captchaLabel') }}<span class="text-error-500">*</span></x-ui.label>
                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-base font-semibold text-gray-900 dark:text-white/90" x-text="`${captchaA}x${captchaB}=?`"></span>
                            <button type="button" @click="refreshCaptcha()" aria-label="Refresh captcha"
                                class="inline-flex size-7 items-center justify-center rounded-full text-gray-500 transition-colors hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8" /><path d="M21 3v5h-5" /></svg>
                            </button>
                        </div>
                        {{-- Remaining answer time; reaches zero -> question reloads --}}
                        <div class="mb-3 h-1 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700" role="progressbar" aria-valuemin="0" aria-valuemax="30" :aria-valuenow="Math.max(captchaTime, 0)">
                            <div class="h-full rounded-full transition-[width] duration-1000 ease-linear"
                                :class="captchaTime <= 5 ? 'bg-error-500' : 'bg-brand-500'"
                                :style="`width: ${Math.max(captchaTime, 0) / captchaTotal * 100}%`"></div>
                        </div>
                        <x-ui.input id="captcha" name="captcha" inputmode="numeric" autocomplete="off" required x-model="captchaAnswer" placeholder="{{ __('login.captchaPlaceholder') }}" />
                    </div>

                    <x-ui.button type="submit" size="lg" class="w-full rounded-xl">
                        {{ __('login.submit') }}
                    </x-ui.button>
                </div>
            </form>
        </div>
    </div>

    <p class="mt-4 text-xs text-gray-400 dark:text-gray-500">{{ __('login.version') }}</p>
</div>
