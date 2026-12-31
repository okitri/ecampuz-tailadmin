{{--
    Halaman detail Mahasiswa ePembayaran (new page).
    Medium detail mengikuti jumlah fieldnya yang > 6 dan terbagi beberapa
    section logis (Form Complexity-Based Pattern, design-rules.md §4):
    detail memakai new page dengan layout section label–data Profile,
    sama seperti detail Program Studi. Read-only: footer hanya Tutup
    (kembali ke list) karena data berasal dari eAdmisi — tidak ada Ubah.
--}}

@extends('layouts.app')

@section('content')
    <div class="space-y-5">
        {{-- Page header --}}
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="flex items-center gap-2.5 text-xl font-semibold text-gray-900 dark:text-white/90">
                    <x-svg.users class="size-6 shrink-0 text-gray-900 dark:text-white/90" />
                    {{ __('epembayaranMahasiswa.detailTitle') }}
                </h1>
                <nav aria-label="Breadcrumb" class="mt-1">
                    <ol class="flex items-center gap-1.5 text-sm">
                        <li>
                            <a href="{{ route('epembayaran.dashboard') }}" class="text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">{{ __('sidebar.items.beranda') }}</a>
                        </li>
                        <li aria-hidden="true">
                            <x-svg.chevron-right class="size-4 text-gray-400 rtl:rotate-180 dark:text-gray-500" />
                        </li>
                        <li class="text-gray-500 dark:text-gray-400">{{ __('sidebar.items.akademik') }}</li>
                        <li aria-hidden="true">
                            <x-svg.chevron-right class="size-4 text-gray-400 rtl:rotate-180 dark:text-gray-500" />
                        </li>
                        <li>
                            <a href="{{ route('epembayaran.mahasiswa.index') }}" class="text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">{{ __('epembayaranMahasiswa.breadcrumb') }}</a>
                        </li>
                        <li aria-hidden="true">
                            <x-svg.chevron-right class="size-4 text-gray-400 rtl:rotate-180 dark:text-gray-500" />
                        </li>
                        <li class="text-gray-400 dark:text-gray-500" aria-current="page">{{ __('epembayaranMahasiswa.detail') }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Detail card: section label–data per kelompok field --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <div class="space-y-7 px-5 py-5 sm:px-6 sm:py-6">
                <x-main.epembayaran.mahasiswa.detail-fields :mahasiswa="$mahasiswa" />
            </div>

            <div class="flex items-center justify-end gap-2.5 border-t border-gray-200 px-5 py-4 sm:px-6 dark:border-gray-800">
                <x-ui.button as="a" href="{{ route('epembayaran.mahasiswa.index') }}" variant="outline" size="sm" class="rounded-lg">
                    {{ __('epembayaranMahasiswa.form.close') }}
                </x-ui.button>
            </div>
        </div>
    </div>
@endsection
