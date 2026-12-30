<header
    class="sticky top-0 z-50 flex w-full shrink-0 border-gray-200 bg-white xl:border-b dark:border-gray-800 dark:bg-gray-900"
    x-data="{
        isApplicationMenuOpen: false,
        toggleApplicationMenu() {
            this.isApplicationMenuOpen = !this.isApplicationMenuOpen;
        }
    }">
    <div class="flex grow flex-col items-center justify-between xl:flex-row xl:px-6">
        <!-- Left side content -->
        <div
            class="flex w-full items-center justify-between gap-2 border-b border-gray-200 px-3 py-3 sm:gap-4 xl:justify-normal xl:border-b-0 xl:px-0 xl:py-4 dark:border-gray-800">

            <!-- Desktop sidebar toggle (xl and up) -->
            <x-ui.button variant="ghost" size="icon" class="hidden text-gray-500 xl:inline-flex lg:size-11 dark:text-gray-400"
                aria-label="{{ __('header.toggleSidebar') }}" @click.stop="$store.sidebar.toggleExpanded()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="size-auto! rtl:-scale-x-100" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" /><path d="M9 3v18" /></svg>
            </x-ui.button>

            <!-- Mobile sidebar toggle (below xl) -->
            <x-ui.button variant="ghost" size="icon" class="text-gray-500 xl:hidden lg:size-11 dark:text-gray-400"
                aria-label="{{ __('header.toggleSidebar') }}" @click.stop="$store.sidebar.toggleMobileOpen()">
                <x-svg.x x-show="$store.sidebar.isMobileOpen" class="size-6" />
                <svg x-show="!$store.sidebar.isMobileOpen" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="size-auto! rtl:-scale-x-100" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" /><path d="M9 3v18" /></svg>
            </x-ui.button>

            <!-- Tenant (desktop only) -->
            <span class="hidden h-6 w-px bg-gray-200 xl:block dark:bg-gray-800"></span>
            <div class="hidden items-center gap-2.5 xl:flex">
                <img src="/assets/images/logo/logo-ski.png" alt="{{ __('login.tenantShort') }}" width="36" height="36" class="h-9 w-auto shrink-0 rounded-md object-cover" />
                <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('login.tenantName') }}</span>
            </div>

            <!-- Logo (mobile only): brand mengikuti modul yang sedang dibuka -->
            @php
                $headerModule = \App\Helpers\MenuHelper::currentModule();
                $headerBrandName = $headerModule['name'] ?? __('login.appName');
                $headerBrandLogo = $headerModule['logo'] ?? '/assets/images/logo/logo-app.png';
            @endphp
            <a href="/" class="flex items-center gap-2.5 xl:hidden">
                <img src="{{ $headerBrandLogo }}" alt="{{ $headerBrandName }}" width="36" height="36" class="size-9 shrink-0 rounded-lg object-cover" />
                <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $headerBrandName }}</span>
            </a>

            <!-- Application menu toggle (mobile only) -->
            <x-ui.button variant="ghost" size="icon" aria-label="Toggle application menu"
                class="text-gray-700 xl:hidden dark:text-gray-400" @click="toggleApplicationMenu()">
                <x-svg.horizontal-dots />
            </x-ui.button>

        </div>

        <!-- Right side content -->
        <div :class="isApplicationMenuOpen ? 'flex' : 'hidden'"
            class="w-full items-center justify-between gap-4 px-5 py-4 shadow-theme-md xl:flex xl:justify-end xl:px-0 xl:shadow-none">
            <div class="2xsm:gap-3 flex items-center gap-2 sm:gap-3">
                @if (! empty($activePeriodeLabel))
                    <span class="hidden items-center rounded-full bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-600 lg:inline-flex dark:bg-white/5 dark:text-gray-300">{{ $activePeriodeLabel }}</span>
                @endif
                <span class="hidden h-6 w-px bg-gray-200 xl:block dark:bg-gray-800"></span>

                <!-- Theme toggler -->
                <x-ui.button variant="ghost" size="icon" class="text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white" aria-label="Toggle theme" @click="$store.theme.toggle()">
                    <x-svg.sun x-show="$store.theme.resolvedTheme === 'dark'" />
                    <x-svg.moon x-show="$store.theme.resolvedTheme !== 'dark'" />
                </x-ui.button>

                <x-header.notification-dropdown />
            </div>
            <x-header.user-dropdown />
        </div>
    </div>
</header>
