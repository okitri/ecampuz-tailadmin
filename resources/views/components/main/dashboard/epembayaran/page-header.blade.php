<div class="flex flex-wrap items-start justify-between gap-3">
    <div>
        <h1 class="flex items-center gap-2.5 text-xl font-semibold text-gray-900 dark:text-white/90">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-6 shrink-0 text-gray-900 dark:text-white/90" aria-hidden="true"><rect width="7" height="9" x="3" y="3" rx="1" /><rect width="7" height="5" x="14" y="3" rx="1" /><rect width="7" height="9" x="14" y="12" rx="1" /><rect width="7" height="5" x="3" y="16" rx="1" /></svg>
            {{ __('epembayaran.title') }}
        </h1>
        <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ __('epembayaran.breadcrumb') }}</p>
    </div>

    <div class="flex items-center gap-2">
        <x-ui.button variant="ghost" size="icon-sm" class="text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300" aria-label="Help">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" /><path d="M12 17h.01" /></svg>
        </x-ui.button>
        <x-ui.button x-show="!customize" variant="outline" size="sm" class="gap-1.5 rounded-lg" @click="customize = true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="21" x2="14" y1="4" y2="4" /><line x1="10" x2="3" y1="4" y2="4" /><line x1="21" x2="12" y1="12" y2="12" /><line x1="8" x2="3" y1="12" y2="12" /><line x1="21" x2="16" y1="20" y2="20" /><line x1="12" x2="3" y1="20" y2="20" /><line x1="14" x2="14" y1="2" y2="6" /><line x1="8" x2="8" y1="10" y2="14" /><line x1="16" x2="16" y1="18" y2="22" /></svg>
            {{ __('dashboard.customize') }}
        </x-ui.button>
        <span x-show="customize" x-cloak class="flex items-center gap-2">
            <x-ui.button variant="outline" size="sm" class="gap-1.5 rounded-lg" @click="resetLayout()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" /><path d="M3 3v5h5" /></svg>
                {{ __('dashboard.customize.reset') }}
            </x-ui.button>
            <x-ui.button size="sm" class="gap-1.5 rounded-lg" @click="customize = false">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                {{ __('dashboard.customize.done') }}
            </x-ui.button>
        </span>
    </div>
</div>
