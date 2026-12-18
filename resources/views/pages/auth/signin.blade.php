@extends('layouts.fullscreen-layout')

@section('content')
    <div class="relative flex min-h-screen flex-col bg-brand-25 dark:bg-gray-900">
        {{-- Brand (top-left) --}}
        <div class="absolute start-5 top-5 z-10 flex items-center gap-3 sm:start-8 sm:top-8">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-xl leading-none font-bold text-white shadow-theme-xs">{{ \Illuminate\Support\Str::substr(__('login.appName'), 0, 1) }}</span>
            <span>
                <span class="block text-base leading-tight font-semibold text-gray-900 dark:text-white">{{ __('login.appName') }}</span>
                <span class="block text-xs leading-tight text-gray-500 dark:text-gray-400">{{ __('login.appTagline') }}</span>
            </span>
        </div>

        <main class="flex flex-1 items-center justify-center px-4 py-20">
            <x-main.auth.login-card :captcha="$captcha ?? ['a' => 2, 'b' => 4]" />
        </main>

        {{-- Theme toggler --}}
        <div class="fixed end-6 bottom-6 z-50">
            <button
                class="bg-brand-500 hover:bg-brand-600 inline-flex size-14 items-center justify-center rounded-full text-white transition-colors"
                @click.prevent="$store.theme.toggle()" aria-label="Toggle theme">
                <svg class="hidden size-5 dark:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4" /><path d="M12 2v2" /><path d="M12 20v2" /><path d="m4.93 4.93 1.41 1.41" /><path d="m17.66 17.66 1.41 1.41" /><path d="M2 12h2" /><path d="M20 12h2" /><path d="m6.34 17.66-1.41 1.41" /><path d="m19.07 4.93-1.41 1.41" /></svg>
                <svg class="size-5 dark:hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" /></svg>
            </button>
        </div>
    </div>
@endsection
