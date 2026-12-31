@extends('layouts.app')

@section('content')
    {{-- State tabel (epembayaranMahasiswaTable) dimiliki wrapper halaman agar
         page-header dan tabel berbagi satu Alpine scope — pola yang sama
         dengan halaman list lain. Halaman ini read-only: data mahasiswa
         ditarik dari eAdmisi, jadi tidak ada modal form/detail, konfirmasi
         hapus, ataupun tombol Tambah. Detail memakai new page karena
         fieldnya > 6 dan terbagi beberapa section (Form Complexity-Based
         Pattern, design-rules.md §4). --}}
    <div x-data="epembayaranMahasiswaTable"
        data-endpoint="{{ route('epembayaran.mahasiswa.data') }}"
        data-show-url="{{ route('epembayaran.mahasiswa.show', '__ID__') }}"
        data-load-error="{{ __('epembayaranMahasiswa.messages.loadError') }}"
        data-showing="{{ __('epembayaranMahasiswa.showing') }}"
        data-page-of="{{ __('tablePagination.pageOf') }}"
        class="space-y-5">
        <x-main.epembayaran.mahasiswa.page-header />

        <x-main.epembayaran.mahasiswa.table />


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
