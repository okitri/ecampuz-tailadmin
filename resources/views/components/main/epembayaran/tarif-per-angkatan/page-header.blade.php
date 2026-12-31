{{--
    Page header Tarif per Angkatan ePembayaran (Pengaturan -> Tarif & Potongan).
    Tombol Tambah di kanan membuka form new page; tombol Hapus massal di
    sampingnya pada sistem asal diabaikan (tidak ada checkbox/mass action).
--}}
<div class="flex flex-wrap items-start justify-between gap-3 print:hidden">
    <div data-tour-step
        data-tour-title="{{ __('tour.epembayaranTarifPerAngkatan.headerTitle') }}"
        data-tour-desc="{{ __('tour.epembayaranTarifPerAngkatan.headerDesc') }}">
        <h1 class="flex items-center gap-2.5 text-xl font-semibold text-gray-900 dark:text-white/90">
            <x-svg.banknote class="size-6 shrink-0 text-gray-900 dark:text-white/90" />
            {{ __('epembayaranTarifPerAngkatan.title') }}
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
                <li class="text-gray-400 dark:text-gray-500" aria-current="page">{{ __('epembayaranTarifPerAngkatan.breadcrumb') }}</li>
            </ol>
        </nav>
    </div>

    <div class="flex items-center gap-2">
        <x-common.help-tour :label="__('epembayaranTarifPerAngkatan.help')" />
        {{-- Tombol Hapus massal di samping Tambah pada sistem asal diabaikan. --}}
        <x-ui.button as="a" href="{{ route('epembayaran.tarifPerAngkatan.create') }}" size="sm" class="gap-1.5 rounded-lg px-4"
            data-tour-step
            data-tour-title="{{ __('tour.epembayaranTarifPerAngkatan.addTitle') }}"
            data-tour-desc="{{ __('tour.epembayaranTarifPerAngkatan.addDesc') }}">
            <x-svg.plus class="size-4" />
            {{ __('epembayaranTarifPerAngkatan.add') }}
        </x-ui.button>
    </div>
</div>
