@extends('layouts.showcase')

@section('content')
    {{-- App Showcase dua varian:
         - Administrator: hero tenant + pill paket, grid katalog 19 modul
           (hanya modul yang sudah ada yang bisa diklik).
         - Role multi-modul lain (Admin Admisi): sambutan + kartu modulnya.
         Pencarian menyaring kartu secara langsung (client-side). --}}
    @php
        $isAdministrator = $isAdministrator ?? false;
        $totalModules = $isAdministrator ? count($modules) : $user->moduleCountForShowcase();
    @endphp

    <div x-data="{
            query: '',
            matches(module) {
                if (!this.query.trim()) return true;
                const q = this.query.trim().toLowerCase();
                return (module.name + ' ' + module.tagline).toLowerCase().includes(q);
            },
        }">
        @if ($isAdministrator)
            {{-- Hero tenant + paket --}}
            <section class="relative overflow-hidden rounded-3xl border border-brand-100 bg-brand-25 px-6 py-10 text-center dark:border-brand-500/20 dark:bg-brand-500/5">
                <div class="pointer-events-none absolute inset-0 opacity-60 dark:opacity-20" style="background-image: radial-gradient(circle, var(--color-brand-200) 1px, transparent 1px); background-size: 28px 28px;"></div>
                <div class="relative flex flex-col items-center">
                    <img src="/assets/images/logo/logo-ski.png" alt="{{ __('login.tenantShort') }}" width="72" height="72" class="size-18 rounded-2xl object-cover shadow-theme-sm" />
                    <h1 class="mt-5 text-2xl font-bold tracking-wide text-gray-900 uppercase sm:text-3xl dark:text-white/90">{{ __('login.tenantName') }}</h1>
                    <span class="mt-4 inline-flex items-center gap-2 rounded-full bg-brand-500 px-4 py-1.5 text-sm font-semibold text-white shadow-theme-xs">
                        <x-svg.crown class="size-4" />
                        {{ __('apps.package') }}
                    </span>
                </div>
            </section>
        @else
            <h1 class="text-2xl font-semibold text-gray-900 sm:text-[28px] dark:text-white/90">
                {{ __('apps.greeting', ['name' => $user->name]) }}
            </h1>
            <p class="mt-2 text-sm text-gray-500 sm:text-[15px] dark:text-gray-400">
                {{ __('apps.subtitle', ['role' => $user->roleLabel(), 'count' => $totalModules]) }}
            </p>
        @endif

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <div class="relative w-full max-w-xs">
                <x-svg.search class="pointer-events-none absolute start-3 top-1/2 size-4.5 -translate-y-1/2 text-gray-400" />
                <x-ui.input type="search" x-model="query" placeholder="{{ __('apps.searchPlaceholder') }}" class="h-10 ps-9 text-sm" aria-label="{{ __('apps.searchPlaceholder') }}" />
            </div>

            <p class="inline-flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                {{ __('apps.activeModules') }}
                <x-ui.badge variant="light" color="error" size="sm" class="rounded-full">{{ $totalModules }}</x-ui.badge>
            </p>
        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-2 {{ $isAdministrator ? 'xl:grid-cols-4' : 'xl:grid-cols-3' }}">
            @foreach ($modules as $module)
                @php
                    $clickable = $module['implemented'] && $module['path'];
                    $tag = $clickable ? 'a' : 'div';
                @endphp

                <{{ $tag }} @if ($clickable) href="{{ $module['path'] }}" @endif
                    x-show="matches({ name: @js($module['name']), tagline: @js($module['tagline']) })"
                    @if ($clickable) aria-label="{{ $module['name'] }}" @else aria-disabled="true" title="{{ __('apps.notAvailable') }}" @endif
                    class="group flex items-center gap-4 rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-theme-xs transition-all dark:border-gray-800 dark:bg-white/3 {{ $clickable ? 'hover:border-brand-200 hover:shadow-theme-sm dark:hover:border-brand-500/30' : 'cursor-not-allowed opacity-70' }}">
                    <img src="/assets/images/logo/logo-app.png" alt="{{ $module['name'] }}" width="44" height="44" class="size-11 shrink-0 rounded-xl object-cover" />
                    <span class="min-w-0 flex-1">
                        <x-ui.tooltip :text="$module['name']" side="top" align="start">
                            <span class="block truncate text-[15px] font-semibold text-gray-800 dark:text-white/90">{{ $module['name'] }}</span>
                        </x-ui.tooltip>
                        <span class="mt-0.5 block text-sm leading-snug text-gray-500 dark:text-gray-400">{{ $module['tagline'] }}</span>
                    </span>
                    <x-svg.chevron-right class="size-5 shrink-0 text-gray-400 dark:text-gray-500 {{ $clickable ? 'transition-transform group-hover:translate-x-0.5 rtl:rotate-180 rtl:group-hover:-translate-x-0.5' : 'rtl:rotate-180' }}" />
                </{{ $tag }}>
            @endforeach
        </div>

        <p x-show="query.trim() && !{{ Js::from(array_map(fn ($m) => mb_strtolower($m['name'].' '.$m['tagline']), $modules)) }}.some((t) => t.includes(query.trim().toLowerCase()))"
            class="mt-6 text-sm text-gray-500 dark:text-gray-400">
            {{ __('apps.noModuleFound') }}
        </p>
    </div>
@endsection
