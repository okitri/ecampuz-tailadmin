@extends('layouts.app')

@section('content')
    {{-- State tabel (programStudiTable) dimiliki wrapper halaman agar page-header,
         tabel, dan modal berbagi satu Alpine scope.
         Form tambah/ubah & detail memakai new page (Form Complexity-Based
         Pattern): tombol Tambah/Ubah/Detail menaut ke route create/edit/show. --}}
    <div x-data="programStudiTable"
        data-endpoint="{{ route('program-studi.data') }}"
        data-store-url="{{ route('program-studi.store') }}"
        data-edit-url="{{ route('program-studi.edit', '__ID__') }}"
        data-show-url="{{ route('program-studi.show', '__ID__') }}"
        data-update-url="{{ route('program-studi.update', '__ID__') }}"
        data-destroy-url="{{ route('program-studi.destroy', '__ID__') }}"
        data-mass-destroy-url="{{ route('program-studi.massDestroy') }}"
        data-load-error="{{ __('programStudi.messages.loadError') }}"
        data-save-error="{{ __('programStudi.messages.saveError') }}"
        data-showing="{{ __('programStudi.showing') }}"
        data-page-of="{{ __('tablePagination.pageOf') }}"
        data-selected-count="{{ __('programStudi.selectedCount') }}"
        data-mass-delete-desc="{{ __('programStudi.massDeleteDesc') }}"
        class="space-y-5">
        <x-main.eadmisi.program-studi.page-header />

        <x-main.eadmisi.program-studi.table />

        <x-main.eadmisi.program-studi.delete-modal />
        <x-main.eadmisi.program-studi.mass-delete-modal />

        <x-main.eadmisi.program-studi.mass-action-bar />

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
