{{--
    Halaman detail Program Studi (new page).
    Medium detail mengikuti form tambahnya (Form Complexity-Based Pattern,
    design-rules.md §4): form kompleks memakai new page, detailnya juga new
    page dengan layout section yang sama seperti form (label–data Profile).
--}}

@extends('layouts.app')

@section('content')
    <div class="space-y-5">
        {{-- Page header --}}
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="flex items-center gap-2.5 text-xl font-semibold text-gray-900 dark:text-white/90">
                    <x-svg.graduation-cap class="size-6 shrink-0 text-gray-900 dark:text-white/90" />
                    {{ __('programStudi.detailTitle') }}
                </h1>
                <nav aria-label="Breadcrumb" class="mt-1">
                    <ol class="flex items-center gap-1.5 text-sm">
                        <li>
                            <a href="{{ route('dashboard') }}" class="text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">{{ __('sidebar.items.dashboard') }}</a>
                        </li>
                        <li aria-hidden="true">
                            <x-svg.chevron-right class="size-4 text-gray-400 rtl:rotate-180 dark:text-gray-500" />
                        </li>
                        <li>
                            <a href="{{ route('program-studi.index') }}" class="text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">{{ __('programStudi.breadcrumb') }}</a>
                        </li>
                        <li aria-hidden="true">
                            <x-svg.chevron-right class="size-4 text-gray-400 rtl:rotate-180 dark:text-gray-500" />
                        </li>
                        <li class="text-gray-400 dark:text-gray-500" aria-current="page">{{ __('programStudi.detail') }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Detail card: section sama seperti form tambah data --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <div class="space-y-7 px-5 py-5 sm:px-6 sm:py-6">
                <x-main.eadmisi.program-studi.detail-fields :programStudi="$programStudi" />
            </div>

            <div class="flex items-center justify-end gap-2.5 border-t border-gray-200 px-5 py-4 sm:px-6 dark:border-gray-800">
                <x-ui.button as="a" href="{{ route('program-studi.index') }}" variant="outline" size="sm" class="rounded-lg">
                    {{ __('programStudi.form.close') }}
                </x-ui.button>
                <x-ui.button as="a" href="{{ route('program-studi.edit', $programStudi) }}" variant="outline" size="sm" class="h-9 gap-2 rounded-lg px-4">
                    <x-svg.pencil class="size-4.5" />
                    <span>{{ __('programStudi.edit') }}</span>
                </x-ui.button>
            </div>
        </div>
    </div>
@endsection
