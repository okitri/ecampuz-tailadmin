{{--
    Mass action bar — muncul saat ada baris tercentang. Aksi yang tersedia
    mengikuti behavior data: untuk Periode hanya Hapus (massal aktifkan
    ambigu karena hanya satu periode aktif). Bar melayang di bawah-tengah.
--}}
<div x-show="selectedCount > 0" x-cloak x-transition.opacity.duration.200ms
    class="fixed bottom-5 start-1/2 z-[90] flex -translate-x-1/2 items-center gap-3 rounded-2xl border border-gray-200 bg-white px-4 py-2.5 shadow-theme-lg rtl:translate-x-1/2 dark:border-gray-700 dark:bg-gray-800 print:hidden"
    role="region" aria-live="polite">
    <span class="inline-flex items-center gap-2 text-sm font-medium whitespace-nowrap text-gray-800 dark:text-white/90">
        <x-svg.check-circle class="size-5 shrink-0 text-brand-500" />
        <span x-text="selectedText"></span>
    </span>

    <span class="h-5 w-px bg-gray-200 dark:bg-gray-700"></span>

    <x-ui.button variant="destructive" size="sm" class="gap-1.5 rounded-lg" @click="openMassDelete()">
        <x-svg.trash-bin class="size-4" />
        {{ __('periode.deleteSelected') }}
    </x-ui.button>

    <x-ui.button variant="ghost" size="icon-sm" class="text-gray-400 hover:text-gray-600 dark:text-gray-400 dark:hover:text-white" @click="clearSelection()" aria-label="{{ __('periode.clearSelection') }}" title="{{ __('periode.clearSelection') }}">
        <x-svg.x class="size-4.5" />
    </x-ui.button>
</div>
