<div class="h-full rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
    <div class="flex items-center gap-2.5">
        <span class="flex size-8 items-center justify-center rounded-full bg-gray-100 text-gray-500 dark:bg-white/5 dark:text-gray-400">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="8" height="4" x="8" y="2" rx="1" ry="1" /><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" /><path d="M12 11h4" /><path d="M12 16h4" /><path d="M8 11h.01" /><path d="M8 16h.01" /></svg>
        </span>
        <h3 class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('calon.billing') }}</h3>
    </div>

    <div class="mt-5 flex flex-col items-center gap-3 pb-1">
        <span class="relative text-gray-300 dark:text-gray-600" aria-hidden="true">
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2" /><line x1="2" x2="22" y1="10" y2="10" /></svg>
            <span class="absolute -end-2 -bottom-1 flex size-5 items-center justify-center rounded-full bg-success-500 text-white ring-2 ring-white dark:ring-gray-900">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
            </span>
        </span>
        <p class="text-sm text-gray-400 dark:text-gray-500">{{ __('calon.billingEmpty') }}</p>
    </div>
</div>
