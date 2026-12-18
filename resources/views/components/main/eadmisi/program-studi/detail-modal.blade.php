{{--
    Modal detail format label–data halaman Profile: label kecil di atas dan
    nilai medium di bawah. Menampilkan Kode, Program Studi, Jenjang, Fakultas,
    dan Status. Tombol Ubah berada di footer (tanpa tombol Tutup; ikon X ada
    di header).
--}}
<div x-show="showDetail" x-cloak class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true"
    @keydown.escape.window="showDetail = false">
    <div class="fixed inset-0 bg-gray-900/50" @click="showDetail = false"></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div x-show="showDetail" x-transition.opacity.scale.origin-center @click.stop
            class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:border dark:border-gray-800 dark:bg-gray-800">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-base font-semibold text-gray-800 sm:text-lg dark:text-white/90">{{ __('programStudi.detailTitle') }}</h2>

                <x-ui.button variant="ghost" size="icon-xs" class="shrink-0 text-gray-400 hover:text-gray-600 dark:text-gray-400 dark:hover:text-white" @click="showDetail = false" aria-label="{{ __('programStudi.form.close') }}">
                    <x-svg.x class="size-4.5" />
                </x-ui.button>
            </div>

            <template x-if="detail">
                <div class="mt-6 grid grid-cols-1 gap-4">
                    <div class="flex flex-col gap-1 sm:gap-2">
                        <p class="text-xs font-normal text-gray-500 sm:text-sm dark:text-gray-400">{{ __('programStudi.table.code') }}</p>
                        <p class="text-sm font-medium text-gray-800 sm:text-base dark:text-white/90" x-text="detail.kode || '—'"></p>
                    </div>
                    <div class="flex flex-col gap-1 sm:gap-2">
                        <p class="text-xs font-normal text-gray-500 sm:text-sm dark:text-gray-400">{{ __('programStudi.table.name') }}</p>
                        <p class="text-sm font-medium text-gray-800 sm:text-base dark:text-white/90" x-text="detail.nama || '—'"></p>
                    </div>
                    <div class="flex flex-col gap-1 sm:gap-2">
                        <p class="text-xs font-normal text-gray-500 sm:text-sm dark:text-gray-400">{{ __('programStudi.table.level') }}</p>
                        <p class="text-sm font-medium text-gray-800 sm:text-base dark:text-white/90" x-text="detail.jenjang || '—'"></p>
                    </div>
                    <div class="flex flex-col gap-1 sm:gap-2">
                        <p class="text-xs font-normal text-gray-500 sm:text-sm dark:text-gray-400">{{ __('programStudi.table.faculty') }}</p>
                        <p class="text-sm font-medium text-gray-800 sm:text-base dark:text-white/90" x-text="detail.fakultas || '—'"></p>
                    </div>
                    <div class="flex flex-col gap-1 sm:gap-2">
                        <p class="text-xs font-normal text-gray-500 sm:text-sm dark:text-gray-400">{{ __('programStudi.table.status') }}</p>
                        <p>
                            <span class="inline-flex h-6 items-center rounded-lg px-2.5 py-0.5 text-xs font-medium whitespace-nowrap"
                                :class="detail.is_active
                                    ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
                                    : 'bg-gray-100 text-gray-700 dark:bg-white/5 dark:text-gray-300'"
                                x-text="detail.status_label"></span>
                        </p>
                    </div>
                </div>
            </template>

            <div class="mt-8 flex items-center justify-end">
                <x-ui.button type="button" variant="outline" size="sm" class="h-9 gap-2 rounded-lg px-4" @click="showDetail = false; openEdit(detail)" x-bind:disabled="!detail">
                    <x-svg.pencil class="size-4.5" />
                    <span>{{ __('programStudi.edit') }}</span>
                </x-ui.button>
            </div>
        </div>
    </div>
</div>
