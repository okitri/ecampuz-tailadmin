<div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs sm:p-6 dark:border-gray-800 dark:bg-white/3">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('calon.tracksTitle') }}</h3>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ __('calon.tracksSubtitle') }}</p>
        </div>
        <x-ui.button size="sm" class="gap-1.5 rounded-lg bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-200">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14" /><path d="M12 5v14" /></svg>
            {{ __('calon.newRegistration') }}
        </x-ui.button>
    </div>

    <div class="mt-5 rounded-xl border border-gray-200 p-5 dark:border-gray-800">
        <div class="flex items-start justify-between gap-3">
            <h4 class="text-sm font-semibold text-gray-900 dark:text-white/90">{{ __('calon.trackName') }}</h4>
            <x-ui.badge variant="light" color="success" size="sm" class="rounded-full">{{ __('calon.badgeActive') }}</x-ui.badge>
        </div>

        <p class="mt-3.5 flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0" aria-hidden="true"><path d="M8 2v4" /><path d="M16 2v4" /><rect width="18" height="18" x="3" y="4" rx="2" /><path d="M3 10h18" /></svg>
            {{ __('calon.trackPeriod') }}
        </p>
        <p class="mt-2 flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0" aria-hidden="true"><rect width="20" height="14" x="2" y="5" rx="2" /><circle cx="8" cy="11" r="2" /><path d="M5.5 16.5c.8-1.2 1.5-1.8 2.5-1.8s1.7.6 2.5 1.8" /><path d="M14 9h5" /><path d="M14 13h5" /></svg>
            {{ __('calon.trackReg') }}
        </p>

        <div class="my-4 border-t border-dashed border-gray-200 dark:border-gray-700"></div>

        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('calon.trackDesc') }}</p>

        <div class="mt-4 flex items-center justify-between gap-3">
            <span class="text-base font-bold text-gray-900 dark:text-white">{{ __('calon.trackPrice') }}</span>
            <x-ui.button variant="outline" size="sm" class="rounded-lg">{{ __('calon.detail') }}</x-ui.button>
        </div>
    </div>
</div>
