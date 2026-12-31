@php
    $thClass = 'border-b border-gray-200 px-4 py-3 text-start text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-300';
    $tdClass = 'px-4 py-3.5 text-sm whitespace-nowrap text-gray-600 dark:text-gray-400';
    $eyeButtonClass = 'border-blue-light-200 text-blue-light-600 hover:bg-blue-light-50 hover:text-blue-light-700 dark:border-blue-light-500/30 dark:text-blue-light-400 dark:hover:bg-blue-light-500/10';

    $angkatanFilters = [
        ['value' => 'all', 'label' => __('epembayaranTarifPerAngkatan.angkatan.all')],
        ...\App\Models\TarifPerAngkatan::query()
            ->distinct()
            ->orderByDesc('angkatan')
            ->pluck('angkatan')
            ->map(fn ($angkatan) => ['value' => $angkatan, 'label' => $angkatan])
            ->all(),
    ];
    $jenisFilters = [
        ['value' => 'all', 'label' => __('epembayaranTarifPerAngkatan.jenisPembayaran.all')],
        ...\App\Models\TarifPerAngkatan::query()
            ->distinct()
            ->orderBy('jenis_pembayaran')
            ->pluck('jenis_pembayaran')
            ->map(fn ($jenis) => ['value' => $jenis, 'label' => $jenis])
            ->all(),
    ];
    // Kolom data yang bisa diurutkan & disembunyikan lewat menu Kolom.
    $dataColumns = [
        'angkatan' => __('epembayaranTarifPerAngkatan.table.angkatan'),
        'jenis_pembayaran' => __('epembayaranTarifPerAngkatan.table.jenisPembayaran'),
        'gelombang' => __('epembayaranTarifPerAngkatan.table.gelombang'),
        'program_studi' => __('epembayaranTarifPerAngkatan.table.programStudi'),
        'jalur_masuk' => __('epembayaranTarifPerAngkatan.table.jalurMasuk'),
        'pembayaran_awal' => __('epembayaranTarifPerAngkatan.table.pembayaranAwal'),
        'pembayaran_akhir' => __('epembayaranTarifPerAngkatan.table.pembayaranAkhir'),
        'waktu_kuliah' => __('epembayaranTarifPerAngkatan.table.waktuKuliah'),
        'tarif' => __('epembayaranTarifPerAngkatan.table.tarif'),
        'skema_cicilan' => __('epembayaranTarifPerAngkatan.table.skemaCicilan'),
    ];
@endphp

<div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-theme-xs sm:p-5 dark:border-gray-800 dark:bg-white/3 print:border-0 print:shadow-none">
    {{-- Toolbar: cari, filter, kolom, export, cetak --}}
    <div class="flex flex-wrap items-center gap-2.5 print:hidden"
        data-tour-step
        data-tour-title="{{ __('tour.epembayaranTarifPerAngkatan.toolbarTitle') }}"
        data-tour-desc="{{ __('tour.epembayaranTarifPerAngkatan.toolbarDesc') }}">
        <div class="relative w-full sm:w-72">
            <x-svg.search class="pointer-events-none absolute start-3 top-1/2 size-4.5 -translate-y-1/2 text-gray-400" />
            <x-ui.input type="search" x-model="search" placeholder="{{ __('epembayaranTarifPerAngkatan.searchPlaceholder') }}" class="h-10 ps-9 text-sm" aria-label="{{ __('epembayaranTarifPerAngkatan.searchPlaceholder') }}" />
        </div>

        <x-ui.dropdown-menu>
            <x-ui.dropdown-menu.trigger as-child>
                <x-ui.button variant="outline" size="sm" class="h-10 gap-2 rounded-[10px] px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-white/5">
                    <x-svg.filter class="size-4.5" />
                    {{ __('epembayaranTarifPerAngkatan.filter') }}
                    <span x-show="hasActiveFilter" x-cloak class="size-1.5 rounded-full bg-brand-500"></span>
                    <x-svg.chevron-down class="size-4 text-gray-400" />
                </x-ui.button>
            </x-ui.dropdown-menu.trigger>
            <x-ui.dropdown-menu.content align="start" class="w-56 p-3">
                <p class="px-2 pb-1.5 text-xs font-medium tracking-wide text-gray-400 uppercase">{{ __('epembayaranTarifPerAngkatan.table.angkatan') }}</p>
                @foreach ($angkatanFilters as $option)
                    <x-ui.dropdown-menu.item ::class="angkatanFilter === '{{ $option['value'] }}' ? 'font-semibold text-brand-500 dark:text-brand-400' : ''" @click.capture="setAngkatanFilter('{{ $option['value'] }}')">
                        {{ $option['label'] }}
                        <x-svg.check x-show="angkatanFilter === '{{ $option['value'] }}'" class="ms-auto size-4" />
                    </x-ui.dropdown-menu.item>
                @endforeach

                <x-ui.dropdown-menu.separator class="my-2" />

                <p class="px-2 pb-1.5 text-xs font-medium tracking-wide text-gray-400 uppercase">{{ __('epembayaranTarifPerAngkatan.table.jenisPembayaran') }}</p>
                @foreach ($jenisFilters as $option)
                    <x-ui.dropdown-menu.item ::class="jenisFilter === '{{ $option['value'] }}' ? 'font-semibold text-brand-500 dark:text-brand-400' : ''" @click.capture="setJenisFilter('{{ $option['value'] }}')">
                        {{ $option['label'] }}
                        <x-svg.check x-show="jenisFilter === '{{ $option['value'] }}'" class="ms-auto size-4" />
                    </x-ui.dropdown-menu.item>
                @endforeach

                <template x-if="hasActiveFilter">
                    <div>
                        <x-ui.dropdown-menu.separator class="my-2" />
                        <x-ui.dropdown-menu.item @click.capture="resetFilters()">
                            {{ __('epembayaranTarifPerAngkatan.resetFilter') }}
                        </x-ui.dropdown-menu.item>
                    </div>
                </template>
            </x-ui.dropdown-menu.content>
        </x-ui.dropdown-menu>

        <x-ui.dropdown-menu>
            <x-ui.dropdown-menu.trigger as-child>
                <x-ui.button variant="outline" size="sm" class="h-10 gap-2 rounded-[10px] px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-white/5">
                    <x-svg.columns class="size-4.5" />
                    {{ __('epembayaranTarifPerAngkatan.columns') }}
                    <x-svg.chevron-down class="size-4 text-gray-400" />
                </x-ui.button>
            </x-ui.dropdown-menu.trigger>
            <x-ui.dropdown-menu.content align="start" class="w-56 p-2">
                @foreach ($dataColumns as $column => $label)
                    <div class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm font-medium text-gray-700 transition-colors select-none hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5" @click="columns.{{ $column }} = !columns.{{ $column }}">
                        <x-ui.checkbox ::checked="columns.{{ $column }}" class="pointer-events-none" aria-hidden="true" tabindex="-1" />
                        <span>{{ $label }}</span>
                    </div>
                @endforeach
            </x-ui.dropdown-menu.content>
        </x-ui.dropdown-menu>

        <div class="ms-auto flex items-center gap-2">
            <x-ui.button variant="outline" size="sm" class="h-10 gap-1.5 rounded-[10px] px-3.5 text-gray-600 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white" @click="exportCsv()" aria-label="{{ __('epembayaranTarifPerAngkatan.exportCsv') }}" title="{{ __('epembayaranTarifPerAngkatan.exportCsv') }}">
                <x-svg.download class="size-4.5" />
                <span class="hidden xl:inline">{{ __('epembayaranTarifPerAngkatan.exportCsv') }}</span>
            </x-ui.button>
            <x-ui.button variant="outline" size="sm" class="h-10 gap-1.5 rounded-[10px] px-3.5 text-gray-600 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white" @click="printTable()" aria-label="{{ __('epembayaranTarifPerAngkatan.print') }}" title="{{ __('epembayaranTarifPerAngkatan.print') }}">
                <x-svg.printer class="size-4.5" />
                <span class="hidden xl:inline">{{ __('epembayaranTarifPerAngkatan.print') }}</span>
            </x-ui.button>
        </div>
    </div>

    {{-- Info jumlah data di atas tabel agar progres muat selalu terlihat --}}
    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 print:hidden">
        <p class="text-sm text-gray-500 dark:text-gray-400" x-show="rows.length > 0" x-cloak x-text="showingText"></p>
        <span x-show="rows.length === 0"></span>

        <div class="flex items-center gap-3">
            <span x-show="loading" x-cloak class="inline-flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <svg class="size-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                {{ __('epembayaranTarifPerAngkatan.loading') }}
            </span>

            <span x-show="isInfinite && !hasMore && rows.length > 0 && !loading" x-cloak class="inline-flex items-center gap-1.5 text-sm text-gray-400 dark:text-gray-500">
                <x-svg.check-circle class="size-4 text-green-500" />
                {{ __('epembayaranTarifPerAngkatan.endOfData') }}
            </span>
        </div>
    </div>

    {{-- Tabel data (infinite scroll): area scroll sendiri dengan header sticky.
         Tanpa kolom checkbox/mass action: tombol Hapus massal di samping
         Tambah pada sistem asal diabaikan. --}}
    <div x-ref="tableScroll" data-tour-step
        data-tour-title="{{ __('tour.epembayaranTarifPerAngkatan.tableTitle') }}"
        data-tour-desc="{{ __('tour.epembayaranTarifPerAngkatan.tableDesc') }}"
        class="mt-3 max-h-[calc(100vh-19rem)] min-h-80 overflow-auto rounded-xl border border-gray-200 dark:border-gray-800 print:max-h-none print:overflow-visible">
        <table class="w-full min-w-[1280px] text-sm">
            <thead class="sticky top-0 z-10 bg-gray-50 dark:bg-gray-800 print:static">
                <tr class="bg-gray-50 dark:bg-gray-800">
                        <th class="{{ $thClass }} w-20">
                            <button type="button" class="inline-flex items-center gap-1.5" @click="toggleSort('id')">
                                {{ __('epembayaranTarifPerAngkatan.table.no') }}
                                <span x-show="sort === 'id'" x-cloak class="inline-flex text-brand-500">
                                    <x-svg.arrow-up x-show="direction === 'asc'" class="size-3.5" />
                                    <x-svg.arrow-down x-show="direction !== 'asc'" style="display: none;" class="size-3.5" />
                                </span>
                                <span x-show="sort !== 'id'"><x-svg.sort class="size-3.5 text-gray-400" /></span>
                            </button>
                        </th>
                        <th class="{{ $thClass }}">{{ __('epembayaranTarifPerAngkatan.table.actions') }}</th>
                        @foreach ($dataColumns as $column => $label)
                            <th class="{{ $thClass }}" x-show="columns.{{ $column }}">
                                <button type="button" class="inline-flex w-full items-center justify-between gap-1.5" @click="toggleSort('{{ $column }}')">
                                    <span>{{ $label }}</span>
                                    <span x-show="sort === '{{ $column }}'" x-cloak class="inline-flex text-brand-500">
                                        <x-svg.arrow-up x-show="direction === 'asc'" class="size-3.5" />
                                        <x-svg.arrow-down x-show="direction !== 'asc'" style="display: none;" class="size-3.5" />
                                    </span>
                                    <span x-show="sort !== '{{ $column }}'"><x-svg.sort class="size-3.5 text-gray-400" /></span>
                                </button>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    {{-- Skeleton saat batch pertama dimuat --}}
                    <template x-if="loading && rows.length === 0">
                        @for ($i = 0; $i < 5; $i++)
                            <tr aria-hidden="true">
                                <td class="{{ $tdClass }}"><span class="block h-4 w-6 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}"><span class="block h-4 w-16 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}" x-show="columns.angkatan"><span class="block h-4 w-24 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}" x-show="columns.jenis_pembayaran"><span class="block h-4 w-24 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}" x-show="columns.gelombang"><span class="block h-4 w-32 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}" x-show="columns.program_studi"><span class="block h-4 w-36 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}" x-show="columns.jalur_masuk"><span class="block h-4 w-32 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}" x-show="columns.pembayaran_awal"><span class="block h-4 w-24 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}" x-show="columns.pembayaran_akhir"><span class="block h-4 w-24 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}" x-show="columns.waktu_kuliah"><span class="block h-4 w-12 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}" x-show="columns.tarif"><span class="block h-4 w-24 animate-pulse rounded bg-gray-200 dark:bg-white/10"></span></td>
                                <td class="{{ $tdClass }}" x-show="columns.skema_cicilan"><span class="block h-5 w-14 animate-pulse rounded-full bg-gray-200 dark:bg-white/10"></span></td>
                            </tr>
                        @endfor
                    </template>

                    <template x-for="row in rows" :key="row.id">
                        <tr class="transition-colors hover:bg-gray-50/70 dark:hover:bg-white/2">
                            <td class="{{ $tdClass }}" x-text="row.no"></td>
                            <td class="{{ $tdClass }}">
                                {{-- Mode aksi "menu": Detail + titik-tiga --}}
                                <div x-show="$store.preferences.rowActions === 'menu'" class="flex items-center gap-1.5">
                                    <x-ui.button as="a" variant="outline" size="icon-xs" class="{{ $eyeButtonClass }}" x-bind:href="showUrl(row.id)" x-bind:aria-label="row.angkatan + ' — ' + row.program_studi" title="{{ __('epembayaranTarifPerAngkatan.detail') }}">
                                        <x-svg.eye class="size-4" />
                                    </x-ui.button>

                                    <x-ui.dropdown-menu>
                                        <x-ui.dropdown-menu.trigger as-child>
                                            <x-ui.button variant="outline" size="icon-xs" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white" aria-label="{{ __('epembayaranTarifPerAngkatan.table.actions') }}">
                                                <x-svg.vertical-dots class="size-4" />
                                            </x-ui.button>
                                        </x-ui.dropdown-menu.trigger>
                                        <x-ui.dropdown-menu.content align="end" class="w-48 p-2">
                                            <x-ui.dropdown-menu.item x-bind:to="showUrl(row.id)">
                                                <x-svg.eye class="size-4" />
                                                {{ __('epembayaranTarifPerAngkatan.detail') }}
                                            </x-ui.dropdown-menu.item>
                                            <x-ui.dropdown-menu.item x-bind:to="editUrl(row.id)">
                                                <x-svg.pencil class="size-4" />
                                                {{ __('epembayaranTarifPerAngkatan.edit') }}
                                            </x-ui.dropdown-menu.item>
                                        </x-ui.dropdown-menu.content>
                                    </x-ui.dropdown-menu>
                                </div>

                                {{-- Mode aksi "all" (default): aksi ikon langsung tampil --}}
                                <div x-show="$store.preferences.rowActions === 'all'" class="flex items-center gap-1.5" x-cloak>
                                    <x-ui.button as="a" variant="outline" size="icon-xs" class="{{ $eyeButtonClass }}" x-bind:href="showUrl(row.id)" x-bind:aria-label="row.angkatan + ' — ' + row.program_studi" title="{{ __('epembayaranTarifPerAngkatan.detail') }}">
                                        <x-svg.eye class="size-4" />
                                    </x-ui.button>
                                    <x-ui.button as="a" variant="outline" size="icon-xs" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white" x-bind:href="editUrl(row.id)" x-bind:aria-label="'{{ __('epembayaranTarifPerAngkatan.edit') }} ' + row.angkatan + ' — ' + row.program_studi" title="{{ __('epembayaranTarifPerAngkatan.edit') }}">
                                        <x-svg.pencil class="size-4" />
                                    </x-ui.button>
                                </div>
                            </td>
                            <td class="{{ $tdClass }} font-medium text-gray-800 dark:text-white/90" x-show="columns.angkatan" x-text="row.angkatan"></td>
                            <td class="{{ $tdClass }}" x-show="columns.jenis_pembayaran" x-text="row.jenis_pembayaran"></td>
                            <td class="{{ $tdClass }}" x-show="columns.gelombang" x-text="row.gelombang"></td>
                            <td class="{{ $tdClass }}" x-show="columns.program_studi" x-text="row.program_studi"></td>
                            <td class="{{ $tdClass }}" x-show="columns.jalur_masuk" x-text="row.jalur_masuk"></td>
                            <td class="{{ $tdClass }}" x-show="columns.pembayaran_awal" x-text="row.pembayaran_awal"></td>
                            <td class="{{ $tdClass }}" x-show="columns.pembayaran_akhir" x-text="row.pembayaran_akhir"></td>
                            <td class="{{ $tdClass }}" x-show="columns.waktu_kuliah" x-text="row.waktu_kuliah"></td>
                            <td class="{{ $tdClass }} font-medium text-gray-800 dark:text-white/90" x-show="columns.tarif" x-text="row.tarif"></td>
                            <td class="{{ $tdClass }}" x-show="columns.skema_cicilan">
                                <span class="inline-flex h-5.5 items-center rounded-lg px-2 py-0.5 text-xs font-medium whitespace-nowrap"
                                    :class="row.skema_cicilan
                                        ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
                                        : 'bg-gray-100 text-gray-700 dark:bg-white/5 dark:text-gray-300'"
                                    x-text="row.skema_label"></span>
                            </td>
                        </tr>
                    </template>

                    {{-- Keadaan kosong --}}
                    <tr x-show="!loading && rows.length === 0" style="display: none;">
                        <td colspan="12" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="mb-3 flex size-12 items-center justify-center rounded-full bg-gray-100 dark:bg-white/5">
                                    <x-svg.banknote class="size-6 text-gray-500 dark:text-gray-400" />
                                </div>
                                <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('epembayaranTarifPerAngkatan.emptyTitle') }}</h4>
                                <p class="mt-1 max-w-sm text-sm text-gray-500 dark:text-gray-400">{{ __('epembayaranTarifPerAngkatan.emptyDesc') }}</p>
                            </div>
                        </td>
                    </tr>

                    {{-- Galat muat --}}
                    <tr x-show="loadError && !loading" style="display: none;">
                        <td colspan="12" class="px-6 py-10 text-center">
                            <p class="text-sm font-medium text-red-600 dark:text-red-400" x-text="loadError"></p>
                            <x-ui.button variant="outline" size="sm" class="mt-3 rounded-lg" @click="reset()">{{ __('epembayaranTarifPerAngkatan.retry') }}</x-ui.button>
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- Sentinel infinite scroll di dalam area scroll tabel --}}
            <div x-ref="sentinel" x-show="isInfinite" class="h-px" aria-hidden="true"></div>
        </div>
    </div>
    {{-- Pagination bernomor (mode "paged") — format komponen <x-ui.pagination> TailAdmin --}}
    <div x-show="isPaged" x-cloak class="mt-4 print:hidden">
        {{-- Mobile (< sm): x/y + chevron --}}
        <div class="flex w-full items-center justify-between sm:hidden">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-400">
                <span x-text="page || 1"></span>/<span x-text="lastPage"></span>
            </span>
            <div class="flex items-center gap-2">
                <x-ui.button variant="outline" size="icon" class="rounded-lg"
                    @click="prevPage()" x-bind:disabled="loading || page <= 1"
                    aria-label="{{ __('tablePagination.previous') }}">
                    <x-svg.chevron-left class="size-5 rtl:rotate-180" />
                </x-ui.button>
                <x-ui.button variant="outline" size="icon" class="rounded-lg"
                    @click="nextPage()" x-bind:disabled="loading || !hasMore"
                    aria-label="{{ __('tablePagination.next') }}">
                    <x-svg.chevron-right class="size-5 rtl:rotate-180" />
                </x-ui.button>
            </div>
        </div>

        {{-- Desktop (>= sm): prev + nomor halaman + next --}}
        <div class="hidden items-center justify-between gap-3 sm:flex">
            <p class="text-sm text-gray-500 dark:text-gray-400" x-show="rows.length > 0" x-text="pageText()"></p>
            <span x-show="rows.length === 0"></span>

            <x-ui.pagination class="mx-0 w-auto justify-start">
                <x-ui.pagination.content class="gap-1.5">
                    <x-ui.pagination.item>
                        <button type="button" data-slot="pagination-link" aria-label="{{ __('tablePagination.previous') }}"
                            class="inline-flex size-10 shrink-0 items-center justify-center rounded-[10px] border border-gray-300 bg-transparent text-gray-700 shadow-theme-xs transition-colors hover:bg-gray-50 focus-visible:outline-hidden focus-visible:ring-3 focus-visible:ring-gray-300/50 disabled:pointer-events-none disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50"
                            @click="prevPage()" x-bind:disabled="loading || page <= 1" x-bind:aria-disabled="page <= 1 ? 'true' : null">
                            <x-svg.chevron-left data-icon="inline-start" class="size-5 rtl:rotate-180" />
                        </button>
                    </x-ui.pagination.item>

                    <template x-for="(item, index) in pages" :key="typeof item === 'number' ? item : 'ellipsis-' + index">
                        <x-ui.pagination.item>
                            <template x-if="typeof item === 'string'">
                                <x-ui.pagination.ellipsis />
                            </template>
                            <template x-if="typeof item === 'number'">
                                <button type="button" data-slot="pagination-link"
                                    x-bind:data-active="(page || 1) === item ? 'true' : 'false'"
                                    x-bind:aria-current="(page || 1) === item ? 'page' : null"
                                    x-bind:aria-label="'{{ __('tablePagination.page') }} ' + item"
                                    x-bind:class="(page || 1) === item
                                        ? 'inline-flex size-10 shrink-0 items-center justify-center rounded-[10px] border border-transparent bg-brand-500 text-sm font-medium text-white shadow-theme-xs transition-colors hover:bg-brand-600 focus-visible:outline-hidden focus-visible:ring-3 focus-visible:ring-brand-500/20 dark:bg-brand-500 dark:hover:bg-brand-600'
                                        : 'inline-flex size-10 shrink-0 items-center justify-center rounded-[10px] border border-gray-300 bg-transparent text-sm font-medium text-gray-700 shadow-theme-xs transition-colors hover:bg-gray-50 focus-visible:outline-hidden focus-visible:ring-3 focus-visible:ring-gray-300/50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50'"
                                    x-bind:disabled="loading"
                                    @click="goToPage(item)" x-text="item"></button>
                            </template>
                        </x-ui.pagination.item>
                    </template>

                    <x-ui.pagination.item>
                        <button type="button" data-slot="pagination-link" aria-label="{{ __('tablePagination.next') }}"
                            class="inline-flex size-10 shrink-0 items-center justify-center rounded-[10px] border border-gray-300 bg-transparent text-gray-700 shadow-theme-xs transition-colors hover:bg-gray-50 focus-visible:outline-hidden focus-visible:ring-3 focus-visible:ring-gray-300/50 disabled:pointer-events-none disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50"
                            @click="nextPage()" x-bind:disabled="loading || !hasMore" x-bind:aria-disabled="!hasMore ? 'true' : null">
                            <x-svg.chevron-right data-icon="inline-end" class="size-5 rtl:rotate-180" />
                        </button>
                    </x-ui.pagination.item>
                </x-ui.pagination.content>
            </x-ui.pagination>
        </div>
    </div>

</div>
