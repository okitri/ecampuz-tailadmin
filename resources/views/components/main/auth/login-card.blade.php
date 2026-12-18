{{--
    Login card — standard login design for all projects using this template.
    See design-rules.md ("Halaman Login — Standar Semua Project").
    Per-project branding lives in lang/en.json (login.* keys); do not redesign
    the layout per project. Verified server-side: credentials (Auth) and the
    timed math captcha (30s; bar = remaining time, question auto-reloads via
    GET /captcha when the timer expires). Google OAuth and reset-password
    wiring remain per-project.
--}}
@props([
    'captcha' => ['a' => 2, 'b' => 4],
])
<div class="flex w-full max-w-[400px] flex-col items-center"
    x-data="{
        showEmail: {{ session('loginError') ? 'true' : 'false' }},
        showPassword: false,
        remember: false,
        captchaA: {{ $captcha['a'] ?? 2 }},
        captchaB: {{ $captcha['b'] ?? 4 }},
        captchaAnswer: '',
        captchaTime: 30,
        captchaTotal: 30,
        timer: null,
        init() { if (this.showEmail) this.startTimer(); },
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
                <span class="inline-flex items-center rounded-md bg-brand-50 px-1.5 py-0.5 text-[11px] font-bold tracking-wide text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">{{ __('login.tenantShort') }}</span>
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

            {{-- Google --}}
            <x-ui.button variant="outline" size="lg" class="w-full gap-3 rounded-xl bg-white hover:bg-gray-50 dark:bg-transparent dark:hover:bg-white/5">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M18.7511 10.1944C18.7511 9.47495 18.6915 8.94995 18.5626 8.40552H10.1797V11.6527H15.1003C15.0011 12.4597 14.4654 13.675 13.2749 14.4916L13.2582 14.6003L15.9087 16.6126L16.0924 16.6305C17.7788 15.1041 18.7511 12.8583 18.7511 10.1944Z" fill="#4285F4" />
                    <path d="M10.1788 18.75C12.5895 18.75 14.6133 17.9722 16.0915 16.6305L13.274 14.4916C12.5201 15.0068 11.5081 15.3666 10.1788 15.3666C7.81773 15.3666 5.81379 13.8402 5.09944 11.7305L4.99473 11.7392L2.23868 13.8295L2.20264 13.9277C3.67087 16.786 6.68674 18.75 10.1788 18.75Z" fill="#34A853" />
                    <path d="M5.10014 11.7305C4.91165 11.186 4.80257 10.6027 4.80257 9.99992C4.80257 9.3971 4.91165 8.81379 5.09022 8.26935L5.08523 8.1534L2.29464 6.02954L2.20333 6.0721C1.5982 7.25823 1.25098 8.5902 1.25098 9.99992C1.25098 11.4096 1.5982 12.7415 2.20333 13.9277L5.10014 11.7305Z" fill="#FBBC05" />
                    <path d="M10.1789 4.63331C11.8554 4.63331 12.9864 5.34303 13.6312 5.93612L16.1511 3.525C14.6035 2.11528 12.5895 1.25 10.1789 1.25C6.68676 1.25 3.67088 3.21387 2.20264 6.07218L5.08953 8.26943C5.81381 6.15972 7.81776 4.63331 10.1789 4.63331Z" fill="#EB4335" />
                </svg>
                {{ __('login.googleButton') }}
            </x-ui.button>

            {{-- Divider --}}
            <div class="my-5 flex items-center gap-4">
                <span class="h-px flex-1 bg-gray-200 dark:bg-gray-700"></span>
                <span class="text-xs font-normal tracking-wide text-gray-400 dark:text-gray-500">{{ __('login.or') }}</span>
                <span class="h-px flex-1 bg-gray-200 dark:bg-gray-700"></span>
            </div>

            {{-- State A: choose email login --}}
            <div x-show="!showEmail" x-transition.opacity>
                <x-ui.button size="lg" class="w-full rounded-xl bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-200" @click="showEmail = true; startTimer()">
                    {{ __('login.emailButton') }}
                </x-ui.button>
            </div>

            {{-- State B: email form --}}
            <div x-show="showEmail" x-transition.opacity x-cloak>
                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <x-ui.label for="email" class="mb-2">{{ __('login.emailLabel') }} <span class="text-error-500">*</span></x-ui.label>
                            <x-ui.input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" placeholder="{{ __('login.emailPlaceholder') }}" />
                        </div>

                        <div>
                            <x-ui.label for="password" class="mb-2">{{ __('login.passwordLabel') }} <span class="text-error-500">*</span></x-ui.label>
                            <div class="relative">
                                <x-ui.input id="password" name="password" x-bind:type="showPassword ? 'text' : 'password'" required autocomplete="current-password" placeholder="{{ __('login.passwordPlaceholder') }}" class="pe-11" />
                                <button type="button" @click="showPassword = !showPassword" aria-label="{{ __('login.passwordLabel') }}"
                                    class="absolute top-1/2 end-3 -translate-y-1/2 cursor-pointer text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                                    <x-svg.eye-close x-show="!showPassword" class="size-5" />
                                    <x-svg.eye x-show="showPassword" x-cloak class="size-5" />
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <x-ui.checkbox id="remember" model="remember" @change="remember = $event.detail.checked" />
                                <input type="hidden" name="remember" x-bind:value="remember ? 1 : 0">
                                <x-ui.label for="remember" class="cursor-pointer">{{ __('login.rememberMe') }}</x-ui.label>
                            </div>
                            <a href="/reset-password" class="text-sm font-medium text-brand-500 transition-colors hover:text-brand-600 dark:text-brand-400 dark:hover:text-brand-300">
                                {{ __('login.forgotPassword') }}
                            </a>
                        </div>

                        <div>
                            <x-ui.label for="captcha" class="mb-2">{{ __('login.captchaLabel') }}<span class="text-error-500">*</span></x-ui.label>
                            <div class="mb-2 flex items-center justify-between">
                                <span class="text-base font-semibold text-gray-900 dark:text-white/90" x-text="`${captchaA}x${captchaB}=?`"></span>
                                <button type="button" @click="refreshCaptcha()" aria-label="Refresh captcha"
                                    class="inline-flex size-8 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition-colors hover:border-brand-300 hover:text-brand-600 dark:border-gray-700 dark:text-gray-400 dark:hover:border-brand-500 dark:hover:text-brand-400">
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

                        <x-ui.button type="submit" size="lg" class="w-full rounded-xl bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-200">
                            {{ __('login.emailButton') }}
                        </x-ui.button>
                    </div>
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                {{ __('login.noAccount') }}
                <a href="/signup" class="font-medium text-gray-900 underline underline-offset-2 transition-colors hover:text-brand-600 dark:text-white/90 dark:hover:text-brand-400">{{ __('login.register') }}</a>
            </p>
        </div>
    </div>

    <p class="mt-4 text-xs text-gray-400 dark:text-gray-500">{{ __('login.version') }}</p>
</div>
