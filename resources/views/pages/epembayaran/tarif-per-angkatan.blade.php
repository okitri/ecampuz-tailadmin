@extends('layouts.app')

@section('content')
    {{-- State tabel (epembayaranTarifPerAngkatanTable) dimiliki wrapper halaman agar
         page-header dan tabel berbagi satu Alpine scope — pola yang sama
         dengan halaman list lain. Tarif dikelola langsung di ePembayaran:
         tambah/ubah/detail memakai new page (10 field / 3 section — Form
         Complexity-Based Pattern, design-rules.md §4). Penghapusan massal
         tidak tersedia (tombol Hapus di samping Tambah diabaikan). --}}
    <div x-data="epembayaranTarifPerAngkatanTable"
        data-endpoint="{{ route('epembayaran.tarifPerAngkatan.data') }}"
        data-show-url="{{ route('epembayaran.tarifPerAngkatan.show', '__ID__') }}"
        data-edit-url="{{ route('epembayaran.tarifPerAngkatan.edit', '__ID__') }}"
        data-load-error="{{ __('epembayaranTarifPerAngkatan.messages.loadError') }}"
        data-showing="{{ __('epembayaranTarifPerAngkatan.showing') }}"
        data-page-of="{{ __('tablePagination.pageOf') }}"
        class="space-y-5">
        <x-main.epembayaran.tarif-per-angkatan.page-header />

        <x-main.epembayaran.tarif-per-angkatan.table />


        {{-- Toast notifikasi hasil aksi (mis. gagal ekspor) --}}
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
