@extends('layouts.app')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="flex items-center gap-2.5 text-xl font-semibold text-gray-900 dark:text-white/90">
                    <x-svg.layout-dashboard class="size-6 shrink-0 text-gray-900 dark:text-white/90" />
                    {{ __('eportal.title') }}
                </h1>
                <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ __('eportal.subtitle') }}</p>
            </div>

            <x-ui.button variant="outline" size="sm" as="a" href="{{ route('apps.index') }}" class="gap-1.5 rounded-lg">
                <x-svg.layout-grid class="size-4" />
                {{ __('eportal.allApps') }}
            </x-ui.button>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('eportal.stats.students') }}</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white/90">—</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('eportal.stats.lecturers') }}</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white/90">—</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('eportal.stats.courses') }}</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white/90">—</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('eportal.stats.alerts') }}</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white/90">—</p>
            </div>
        </div>

        <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-10 text-center dark:border-gray-700 dark:bg-white/3">
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('eportal.placeholder') }}</p>
        </div>
    </div>
@endsection
