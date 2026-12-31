<header
    class="sticky top-0 z-50 flex w-full shrink-0 border-gray-200 bg-white xl:border-b dark:border-gray-800 dark:bg-gray-900"
    x-data="{
        isApplicationMenuOpen: false,
        toggleApplicationMenu() {
            this.isApplicationMenuOpen = !this.isApplicationMenuOpen;
        },
        searchQuery: '',
        searchResults: [],
        focusIndex: -1,
        searchTimer: null,
        onSearchInput() {
            clearTimeout(this.searchTimer);
            if (!this.searchQuery.trim()) {
                this.searchResults = [];
                this.focusIndex = -1;
                return;
            }
            this.searchTimer = setTimeout(() => this.loadSearchResults(), 300);
        },
        async loadSearchResults() {
            if (!this.searchQuery.trim()) {
                this.searchResults = [];
                this.focusIndex = -1;
                return;
            }
            // Show loading state
            this.searchResults = [{ loading: true }];
            try {
                const moduleSegment = window.location.pathname.split('/').filter(Boolean)[0] || '';
                const moduleParam = ['eadmisi', 'espmi', 'epembayaran', 'eportal'].includes(moduleSegment) ? '&module=' + moduleSegment : '';
                const response = await fetch('/api/search?q=' + encodeURIComponent(this.searchQuery) + moduleParam);
                const data = await response.json();
                this.searchResults = data.results || [];
                this.focusIndex = 0;
            } catch (error) {
                console.error('Search failed', error);
                this.searchResults = [];
            }
        },
        selectResult(index) {
            if (this.searchResults[index] && this.searchResults[index].type) {
                const result = this.searchResults[index];
                this.searchQuery = result.label || result.name || '';
                this.searchResults = [];
                this.focusIndex = -1;
                // Navigate to the result
                if (result.type === 'menu') {
                    window.location.href = result.path;
                } else if (result.type === 'submenu') {
                    // Navigate to submenu
                    window.location.href = result.path;
                } else if (result.type === 'data') {
                    // Navigate to data item
                    window.location.href = result.path;
                }
            }
        },
        focusNextResult() {
            if (this.searchResults.length > 0) {
                this.focusIndex = Math.min(this.focusIndex + 1, this.searchResults.length - 1);
            }
        },
        focusPrevResult() {
            if (this.searchResults.length > 0) {
                this.focusIndex = Math.max(this.focusIndex - 1, 0);
            }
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
                <!-- Global Search -->
                <div class="relative group">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500">
                        <x-svg.search class="h-4 w-4" />
                    </span>
                    <input
                        type="text"
                        x-ref="searchInput"
                        x-model="searchQuery"
                        @input="onSearchInput()"
                        placeholder="{{ __('header.searchPlaceholder') }}"
                        class="w-36 rounded-full border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 py-2 pl-10 pr-10 text-sm focus:ring-2 focus:ring-primary-600 focus:border-primary-600 dark:placeholder:text-gray-500 sm:w-44"
                        @keydown.escape="searchQuery = ''; searchResults = []; focusIndex = -1"
                        @keydown.down="focusNextResult"
                        @keydown.up="focusPrevResult"
                        @keydown.enter="selectResult(focusIndex)"
                        aria-label="{{ __('header.searchPlaceholder') }}"
                        :aria-activedescendant="focusIndex >= 0 ? 'search-result-' + focusIndex : null"
                    />
                    <span
                        x-show="searchResults[0]?.loading"
                        class="absolute right-9 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500"
                        role="status"
                    >
                        <span class="animate-spin h-4 w-4 inline-block rounded-full border-2 border-gray-300 border-t-primary-600"></span>
                    </span>
                    <button
                        type="button"
                        x-show="searchQuery.length > 0"
                        x-cloak
                        @click="searchQuery = ''; searchResults = []; focusIndex = -1; searchTimer && clearTimeout(searchTimer); $nextTick(() => $refs.searchInput && $refs.searchInput.focus())"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 inline-flex h-5 w-5 items-center justify-center rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:text-gray-500 dark:hover:bg-gray-800 dark:hover:text-gray-300"
                        aria-label="Hapus pencarian"
                    >
                        <x-svg.x class="h-4 w-4" />
                    </button>

                <!-- Search Results Dropdown -->
                <div
                    x-show="searchQuery.trim().length > 0 && searchResults.length > 0 && searchResults[0].loading !== true"
                    class="absolute left-0 top-full mt-2 w-72 rounded-md bg-white dark:bg-gray-900 shadow-lg z-50 border border-gray-200 dark:border-gray-700"
                >
                    <div class="p-2 text-sm text-gray-700 dark:text-gray-300">
                        <p x-show="searchResults.length === 0" class="py-4 text-center text-gray-500 dark:text-gray-400">
                            {{ __('sidebar.searchEmpty') }}
                        </p>
                        <ul class="space-y-1 max-h-80 overflow-y-auto">
                            <template x-for="(r, idx) in searchResults" :key="r.id">
                                <li
                                    class="flex items-center rounded-sm px-3 py-2 cursor-pointer select-none hover:bg-gray-50 dark:hover:bg-gray-800"
                                    :class="focusIndex === idx ? 'bg-gray-50 dark:bg-gray-800' : ''"
                                    @click="selectResult(idx)"
                                    @mouseenter="focusIndex = idx"
                                >
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                        :class="r.type === 'menu'
                                            ? 'bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200'
                                            : (r.type === 'submenu'
                                                ? 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400'
                                                : 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400')"
                                        x-text="r.type_label"
                                    ></span>
                                    <span class="ml-2 truncate max-w-xs" x-text="r.label || r.name || r.title || ''"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                </div>

                @if (! empty($activePeriodeLabel))
                    <span class="hidden shrink-0 items-center whitespace-nowrap rounded-full bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-600 lg:inline-flex dark:bg-white/5 dark:text-gray-300">{{ $activePeriodeLabel }}</span>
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
