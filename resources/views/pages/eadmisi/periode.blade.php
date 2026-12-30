@extends('layouts.app')

@section('content')
    {{-- State tabel (periodeTable) dimiliki wrapper halaman agar page-header,
         tabel, dan modal berbagi satu Alpine scope — pola yang sama dengan
         dashboard customizer di pages/dashboard/index.blade.php. --}}
    <div x-data="periodeTable"
        data-endpoint="{{ route('periode.data') }}"
        data-store-url="{{ route('periode.store') }}"
        data-update-url="{{ route('periode.update', '__ID__') }}"
        data-activate-url="{{ route('periode.activate', '__ID__') }}"
        data-destroy-url="{{ route('periode.destroy', '__ID__') }}"
        data-mass-destroy-url="{{ route('periode.massDestroy') }}"
        data-load-error="{{ __('periode.messages.loadError') }}"
        data-save-error="{{ __('periode.messages.saveError') }}"
        data-showing="{{ __('periode.showing') }}"
        data-page-of="{{ __('tablePagination.pageOf') }}"
        data-selected-count="{{ __('periode.selectedCount') }}"
        data-mass-delete-desc="{{ __('periode.massDeleteDesc') }}"
        class="space-y-5">
        <x-main.eadmisi.periode.page-header />

        <x-main.eadmisi.periode.table />

        <x-main.eadmisi.periode.form-modal />
        <x-main.eadmisi.periode.detail-modal />
        <x-main.eadmisi.periode.delete-modal />
        <x-main.eadmisi.periode.mass-delete-modal />

        <x-main.eadmisi.periode.mass-action-bar />

        {{-- Toast notifikasi hasil aksi --}}
        <div x-show="notice" x-cloak x-transition.opacity.duration.200ms
            class="fixed bottom-5 end-5 z-110 max-w-sm rounded-xl border px-4 py-3 shadow-theme-lg"
            :class="noticeError
                ? 'border-red-200 bg-red-50 text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300'
                : 'border-green-200 bg-green-50 text-green-700 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-300'"
            role="status">
            <p class="text-sm font-medium" x-text="notice"></p>
        </div>
    </div>
@endsection
