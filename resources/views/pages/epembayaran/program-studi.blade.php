@extends('layouts.app')

@section('content')
    {{-- State tabel (epembayaranProgramStudiTable) dimiliki wrapper halaman
         agar page-header dan tabel berbagi satu Alpine scope — pola yang
         sama dengan halaman list lain. Halaman ini read-only: data program
         studi ditarik dari eAdmisi, jadi tidak ada tombol Tambah, modal
         form/detail, konfirmasi hapus, ataupun kolom Aksi (keempat field
         sudah tampil penuh di tabel). --}}
    <div x-data="epembayaranProgramStudiTable"
        data-endpoint="{{ route('epembayaran.programStudi.data') }}"
        data-load-error="{{ __('epembayaranProgramStudi.messages.loadError') }}"
        data-showing="{{ __('epembayaranProgramStudi.showing') }}"
        data-page-of="{{ __('tablePagination.pageOf') }}"
        class="space-y-5">
        <x-main.epembayaran.program-studi.page-header />

        <x-main.epembayaran.program-studi.table />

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
