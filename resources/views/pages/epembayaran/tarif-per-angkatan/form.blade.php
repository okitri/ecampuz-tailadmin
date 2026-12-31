{{--
    Halaman form tambah/ubah Tarif per Angkatan (new page).
    Dipakai bersama oleh create & edit karena pola Form Complexity-Based
    Pattern (design-rules.md §4): form kompleks (10 field / 3 section)
    memakai halaman penuh, bukan modal.
    Variable: $tarifPerAngkatan (null untuk create), $title, $submitUrl, $method.
--}}
@php
    $isEdit = isset($tarifPerAngkatan) && $tarifPerAngkatan !== null;
    $initialForm = [
        'angkatan' => old('angkatan', $tarifPerAngkatan?->angkatan ?? ''),
        'jenis_pembayaran' => old('jenis_pembayaran', $tarifPerAngkatan?->jenis_pembayaran ?? ''),
        'gelombang' => old('gelombang', $tarifPerAngkatan?->gelombang ?? ''),
        'program_studi' => old('program_studi', $tarifPerAngkatan?->program_studi ?? ''),
        'jalur_masuk' => old('jalur_masuk', $tarifPerAngkatan?->jalur_masuk ?? ''),
        'pembayaran_awal' => old('pembayaran_awal', $tarifPerAngkatan?->pembayaran_awal?->format('Y-m-d') ?? ''),
        'pembayaran_akhir' => old('pembayaran_akhir', $tarifPerAngkatan?->pembayaran_akhir?->format('Y-m-d') ?? ''),
        'waktu_kuliah' => old('waktu_kuliah', $tarifPerAngkatan?->waktu_kuliah ?? 'Pagi'),
        'tarif' => old('tarif', $tarifPerAngkatan?->tarif ?? ''),
        'skema_cicilan' => (bool) old('skema_cicilan', $tarifPerAngkatan?->skema_cicilan ?? false),
    ];
@endphp

@extends('layouts.app')

@section('content')
    {{-- Logika form di epembayaran-tarif-per-angkatan-form.js (Alpine.data).
         x-data di Blade hanya kosong agar tidak ada JS string di dalam atribut. --}}
    <div x-data="epembayaranTarifPerAngkatanForm"
        data-initial-form="{{ json_encode($initialForm) }}"
        data-submit-url="{{ $submitUrl }}"
        data-submit-method="{{ strtoupper($method ?? 'POST') }}"
        data-index-url="{{ route('epembayaran.tarifPerAngkatan.index') }}"
        data-save-error="{{ __('epembayaranTarifPerAngkatan.messages.saveError') }}"
        class="space-y-5">
        {{-- Page header --}}
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="flex items-center gap-2.5 text-xl font-semibold text-gray-900 dark:text-white/90">
                    <x-svg.banknote class="size-6 shrink-0 text-gray-900 dark:text-white/90" />
                    {{ $isEdit ? __('epembayaranTarifPerAngkatan.form.editTitle') : __('epembayaranTarifPerAngkatan.form.createTitle') }}
                </h1>
                <nav aria-label="Breadcrumb" class="mt-1">
                    <ol class="flex items-center gap-1.5 text-sm">
                        <li>
                            <a href="{{ route('epembayaran.dashboard') }}" class="text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">{{ __('sidebar.items.beranda') }}</a>
                        </li>
                        <li aria-hidden="true">
                            <x-svg.chevron-right class="size-4 text-gray-400 rtl:rotate-180 dark:text-gray-500" />
                        </li>
                        <li class="text-gray-500 dark:text-gray-400">{{ __('sidebar.groups.settings') }}</li>
                        <li aria-hidden="true">
                            <x-svg.chevron-right class="size-4 text-gray-400 rtl:rotate-180 dark:text-gray-500" />
                        </li>
                        <li class="text-gray-500 dark:text-gray-400">{{ __('sidebar.items.tarifPotongan') }}</li>
                        <li aria-hidden="true">
                            <x-svg.chevron-right class="size-4 text-gray-400 rtl:rotate-180 dark:text-gray-500" />
                        </li>
                        <li>
                            <a href="{{ route('epembayaran.tarifPerAngkatan.index') }}" class="text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">{{ __('epembayaranTarifPerAngkatan.breadcrumb') }}</a>
                        </li>
                        <li aria-hidden="true">
                            <x-svg.chevron-right class="size-4 text-gray-400 rtl:rotate-180 dark:text-gray-500" />
                        </li>
                        <li class="text-gray-400 dark:text-gray-500" aria-current="page">
                            {{ $isEdit ? __('epembayaranTarifPerAngkatan.edit') : __('epembayaranTarifPerAngkatan.add') }}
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

                <x-main.epembayaran.tarif-per-angkatan.form-fields :tarifPerAngkatan="$tarifPerAngkatan ?? null" />
            </div>

            <div class="flex items-center justify-end gap-2.5 border-t border-gray-200 px-5 py-4 sm:px-6 dark:border-gray-800">
                <x-ui.button as="a" href="{{ route('epembayaran.tarifPerAngkatan.index') }}" variant="outline" size="sm" class="rounded-lg">
                    {{ __('epembayaranTarifPerAngkatan.form.cancel') }}
                </x-ui.button>
                <x-ui.button type="submit" size="sm" class="rounded-lg px-4" x-bind:disabled="formSaving">
                    <span x-show="!formSaving">{{ __('epembayaranTarifPerAngkatan.form.save') }}</span>
                    <span x-show="formSaving" style="display: none;">{{ __('epembayaranTarifPerAngkatan.form.saving') }}</span>
                </x-ui.button>
            </div>
        </form>
    </div>
@endsection
