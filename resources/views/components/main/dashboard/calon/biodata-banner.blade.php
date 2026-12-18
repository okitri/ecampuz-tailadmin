<div class="flex flex-wrap items-center gap-4 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 shadow-theme-xs sm:px-6 dark:border-amber-500/30 dark:bg-amber-500/10">
    <span class="relative size-12 shrink-0" aria-hidden="true">
        <svg class="size-12 -rotate-90" viewBox="0 0 36 36">
            <circle cx="18" cy="18" r="14" fill="none" stroke-width="3.5" class="stroke-gray-200 dark:stroke-gray-700" />
            <circle cx="18" cy="18" r="14" fill="none" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="8.8 87.96" class="stroke-brand-500" />
        </svg>
        <span class="absolute inset-0 flex items-center justify-center text-[9px] font-semibold text-gray-700 dark:text-gray-300">10%</span>
    </span>

    <div class="min-w-0 flex-1">
        <p class="text-sm font-semibold text-gray-900 dark:text-white/90">{{ __('calon.biodataBannerTitle') }}</p>
        <p class="mt-0.5 text-sm text-gray-600 dark:text-gray-400">{{ __('calon.biodataBannerText') }}</p>
    </div>

    <x-ui.button variant="outline" size="sm" class="rounded-lg bg-white dark:bg-transparent" @click="biodataOpen = true">
        {{ __('calon.biodataBannerButton') }}
    </x-ui.button>
</div>
