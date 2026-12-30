{{--
    Login card — magic link, sesuai desain "Login Magic Link _ Form Only":
    tenant, judul Masuk + subtitle, field Email saja, tombol "Masuk dengan
    Email" brand. Tanpa kata sandi, tanpa captcha, tanpa Google.
    Submit mengirim tautan masuk sekali pakai (15 menit) ke email; email
    tidak terdaftar menampilkan error di bawah field. Sukses mengarah ke
    halaman "Cek email Anda" (pages/auth/magic-sent.blade.php).
--}}
<div class="flex w-full max-w-[400px] flex-col items-center">
    <div class="w-full rounded-2xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-gray-800">
        <div class="px-6 pt-6 sm:px-8 sm:pt-8">
            {{-- Tenant --}}
            <div class="flex items-center justify-center gap-2.5">
                <img src="/assets/images/logo/logo-ski.png" alt="{{ __('login.tenantShort') }}" width="36" height="36" class="h-9 w-auto shrink-0 rounded-md object-cover" />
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
                        <x-ui.input id="email" name="email" type="email" required autocomplete="email"
                            autofocus value="{{ old('email') }}" placeholder="{{ __('login.emailPlaceholder') }}"
                            @class(['border-red-500 ring-3 ring-red-500/20 focus:border-red-500' => isset($errors) && $errors->has('email'), 'dark:border-red-500/60' => isset($errors) && $errors->has('email')]) />
                        @isset($errors)
                            @error('email')
                                <p class="mt-1.5 text-xs text-error-500" role="alert">{{ $message }}</p>
                            @enderror
                        @endisset
                    </div>

                    <x-ui.button type="submit" size="lg" class="w-full rounded-xl">
                        {{ __('login.emailButton') }}
                    </x-ui.button>
                </div>
            </form>
        </div>
    </div>

    <p class="mt-4 text-xs text-gray-400 dark:text-gray-500">{{ __('login.version') }}</p>
</div>
