@extends('layouts.fullscreen-layout')

@section('content')
    <div class="relative flex min-h-screen flex-col bg-brand-25 dark:bg-gray-900">
        {{-- Butuh Bantuan? (top-right) --}}
        <div class="absolute end-5 top-5 z-10 sm:end-8 sm:top-8">
            <x-common.help-button />
        </div>

        {{-- Brand (top-left) --}}
        <div class="absolute start-5 top-5 z-10 flex items-center gap-3 sm:start-8 sm:top-8">
            <img src="/assets/images/logo/logo-ecampuz.png" alt="{{ __('login.brandName') }}" width="40" height="40" class="size-10 shrink-0 rounded-xl object-cover shadow-theme-xs" />
            <span>
                <span class="block text-base leading-tight font-semibold text-gray-900 dark:text-white">{{ __('login.brandName') }}</span>
                <span class="block text-xs leading-tight text-gray-500 dark:text-gray-400">{{ __('login.brandTagline') }}</span>
            </span>
        </div>

        <main class="flex flex-1 items-center justify-center px-4 py-20">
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

                    <div class="px-6 py-6 text-center sm:px-8 sm:py-7">
                        <h1 class="text-theme-xl font-medium text-gray-900 dark:text-white/90">{{ __('login.magic.checkEmailTitle') }}</h1>

                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="mx-auto mt-5 size-12 text-brand-500" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>

                        <p class="mt-4 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                            {{ __('login.magic.checkEmailDesc') }}
                        </p>
                        <p class="mt-3 text-sm font-semibold break-all text-gray-800 dark:text-white/90">{{ $email }}</p>

                        @if (session('magic_login_attempts'))
                            <p class="mt-3 text-xs text-gray-400 dark:text-gray-500">
                                {{ __('login.magic.attemptsLeft', ['attempted' => session('magic_login_attempts'), 'remaining' => max(3 - (int) session('magic_login_attempts'), 0)]) }}
                            </p>
                        @endif

                        <p class="mt-5 text-sm text-gray-500 dark:text-gray-400">
                            {{ __('login.magic.notSeeEmail') }}
                        </p>

                        <form method="POST" action="{{ route('login.attempt') }}" class="mt-1.5">
                            @csrf
                            <input type="hidden" name="email" value="{{ $email }}" />
                            <x-ui.button type="submit" variant="link" class="text-sm font-medium">
                                {{ __('login.magic.resend') }}
                            </x-ui.button>
                        </form>
                    </div>
                </div>

                <p class="mt-4 text-xs text-gray-400 dark:text-gray-500">{{ __('login.version') }}</p>
            </div>
        </main>
    </div>
@endsection
