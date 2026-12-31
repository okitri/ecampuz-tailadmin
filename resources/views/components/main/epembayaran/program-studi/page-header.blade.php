{{--
    Page header Program Studi ePembayaran (Akademik -> Program Studi).
    Read-only: tidak ada tombol Tambah karena data ditarik dari eAdmisi;
    di kanan hanya ikon bantuan tour halaman.
--}}
<div class="flex flex-wrap items-start justify-between gap-3 print:hidden">
    <div data-tour-step
        data-tour-title="{{ __('tour.epembayaranProgramStudi.headerTitle') }}"
        data-tour-desc="{{ __('tour.epembayaranProgramStudi.headerDesc') }}">
        <h1 class="flex items-center gap-2.5 text-xl font-semibold text-gray-900 dark:text-white/90">
            <x-svg.graduation-cap class="size-6 shrink-0 text-gray-900 dark:text-white/90" />
            {{ __('epembayaranProgramStudi.title') }}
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
                <li class="text-gray-400 dark:text-gray-500" aria-current="page">{{ __('epembayaranProgramStudi.breadcrumb') }}</li>
            </ol>
        </nav>
    </div>

    <div class="flex items-center gap-2">
        <x-common.help-tour :label="__('epembayaranProgramStudi.help')" />
    </div>
</div>
