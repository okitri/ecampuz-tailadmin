{{--
    Halaman form tambah/ubah Program Studi (new page).
    Dipakai bersama oleh create.blade.php & edit.blade.php karena pola
    Form Complexity-Based Pattern (design-rules.md §4): form kompleks > 6
    field / multi-section memakai halaman penuh, bukan modal.
    Variable: $programStudi (null untuk create), $title, $submitUrl, $method.
--}}
@php
    $isEdit = isset($programStudi) && $programStudi !== null;
    $initialForm = [
        'kode' => old('kode', $programStudi?->kode ?? ''),
        'label_nim' => old('label_nim', $programStudi?->label_nim ?? ''),
        'label_no_pendaftaran' => old('label_no_pendaftaran', $programStudi?->label_no_pendaftaran ?? ''),
        'nama' => old('nama', $programStudi?->nama ?? ''),
        'jurusan' => old('jurusan', $programStudi?->jurusan ?? ''),
        'jenjang' => old('jenjang', $programStudi?->jenjang ?? ''),
        'program' => old('program', $programStudi?->program ?? ''),
        'kelompok' => old('kelompok', $programStudi?->kelompok ?? 'Eksakta'),
        'passing_grade' => old('passing_grade', $programStudi?->passing_grade ?? ''),
        'is_active' => (bool) old('is_active', $programStudi?->is_active ?? true),
    ];
@endphp

@extends('layouts.app')

@section('content')
    {{-- Logika form di resources/js/components/program-studi-form.js (Alpine.data).
         x-data di Blade hanya kosong agar tidak ada JS string di dalam atribut
         yang bisa memotong atribut HTML. --}}
    <div x-data="programStudiForm"
        data-initial-form="{{ json_encode($initialForm) }}"
        data-submit-url="{{ $submitUrl }}"
        data-submit-method="{{ strtoupper($method ?? 'POST') }}"
        data-index-url="{{ route('program-studi.index') }}"
        data-save-error="{{ __('programStudi.messages.saveError') }}"
        class="space-y-5">
        {{-- Page header --}}
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="flex items-center gap-2.5 text-xl font-semibold text-gray-900 dark:text-white/90">
                    <x-svg.graduation-cap class="size-6 shrink-0 text-gray-900 dark:text-white/90" />
                    {{ $isEdit ? __('programStudi.form.editTitle') : __('programStudi.form.createTitle') }}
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
                        <li class="text-gray-400 dark:text-gray-500" aria-current="page">
                            {{ $isEdit ? __('programStudi.edit') : __('programStudi.add') }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Form card --}}
        <form @submit.prevent="submitForm()" novalidate
            class="rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <div class="space-y-7 px-5 py-5 sm:px-6 sm:py-6">
                <div x-show="formError" x-cloak class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 dark:border-red-500/30 dark:bg-red-500/10">
                    <p class="text-sm text-red-600 dark:text-red-300" x-text="formError"></p>
                </div>

                <x-main.eadmisi.program-studi.form-fields :programStudi="$programStudi ?? null" />
            </div>

            <div class="flex items-center justify-end gap-2.5 border-t border-gray-200 px-5 py-4 sm:px-6 dark:border-gray-800">
                <x-ui.button as="a" href="{{ route('program-studi.index') }}" variant="outline" size="sm" class="rounded-lg">
                    {{ __('programStudi.form.cancel') }}
                </x-ui.button>
                <x-ui.button type="submit" size="sm" class="rounded-lg px-4" x-bind:disabled="formSaving">
                    <span x-show="!formSaving">{{ __('programStudi.form.save') }}</span>
                    <span x-show="formSaving" style="display: none;">{{ __('programStudi.form.saving') }}</span>
                </x-ui.button>
            </div>
        </form>
    </div>
@endsection
