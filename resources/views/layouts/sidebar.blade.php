@php
    use App\Helpers\MenuHelper;
    $menuGroups = MenuHelper::getMenuGroups(auth()->user()?->activeRole());

    // Get current path
    $currentPath = request()->path();
@endphp

<aside id="sidebar"
    class="fixed flex flex-col mt-0 top-0 px-5 start-0 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-900 h-screen transition-all duration-300 ease-in-out max-xl:duration-200 max-xl:w-[290px] z-50 max-xl:z-101 ltr:border-r rtl:border-l border-gray-200 w-[90px] [.sidebar-expanded_&]:min-w-[290px]"
    x-data="{
        openSubmenus: {},
        searchQuery: '',
        init() {
            // Auto-open Dashboard menu on page load
            this.initializeActiveMenus();
        },
        get normalizedQuery() {
            return this.searchQuery.trim().toLowerCase();
        },
        matches(label) {
            return !this.normalizedQuery || label.toLowerCase().includes(this.normalizedQuery);
        },
        matchesSub(item) {
            if (!this.normalizedQuery) return true;
            if (this.matches(item.name)) return true;
            return (item.subItems ?? []).some((sub) => this.matches(sub.name));
        },
        matchesGroup(groupIndex) {
            if (!this.normalizedQuery) return true;
            return (this.menuData[groupIndex] ?? []).some((item) => this.matchesSub(item));
        },
        isSearchOpen(groupIndex, itemIndex, item) {
            if (!this.normalizedQuery) return this.isSubmenuOpen(groupIndex, itemIndex);
            const data = this.menuData[groupIndex]?.[itemIndex] ?? item;
            return (data.subItems ?? []).some((sub) => this.matches(sub.name));
        },
        initializeActiveMenus() {
            const currentPath = '{{ $currentPath }}';

            @foreach ($menuGroups as $groupIndex => $menuGroup)
                @foreach ($menuGroup['items'] as $itemIndex => $item)
                    @if (isset($item['subItems']))
                        // Check if any submenu item matches current path
                        @foreach ($item['subItems'] as $subItem)
                            if (currentPath === '{{ ltrim($subItem['path'], '/') }}' ||
                                window.location.pathname === '{{ $subItem['path'] }}' ||
                                ('{{ $subItem['path'] }}' === '/ai-settings' && window.location.pathname.startsWith('/ai-settings'))) {
                                this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                            } @endforeach
            @endif
            @endforeach
            @endforeach
        },
        toggleSubmenu(groupIndex, itemIndex) {
            const key = groupIndex + '-' + itemIndex;
            const newState = !this.openSubmenus[key];

            // Close all other submenus when opening a new one
            if (newState) {
                this.openSubmenus = {};
            }

            this.openSubmenus[key] = newState;
        },
        isSubmenuOpen(groupIndex, itemIndex) {
            const key = groupIndex + '-' + itemIndex;
            return this.openSubmenus[key] || false;
        },
        isActive(path) {
            return window.location.pathname === path || (path === '/ai-settings' && window.location.pathname.startsWith('/ai-settings')) || '{{ $currentPath }}' === path.replace(/^\//, '');
        },
        menuData: {{ \Illuminate\Support\Js::from(collect($menuGroups)->map(fn ($g) => collect($g['items'])->map(fn ($i) => [
            'name' => __($i['name']),
            'subItems' => collect($i['subItems'] ?? [])->map(fn ($s) => ['name' => __($s['name'])])->values()->all(),
        ])->values()->all())->values()->all()) }},
    }"
    :class="{
        'translate-x-0': $store.sidebar.isMobileOpen,
        'max-xl:-translate-x-full max-xl:rtl:translate-x-full': !$store.sidebar.isMobileOpen
    }"
    @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">
    <!-- Logo Section: app switcher untuk role multi-modul, logo biasa untuk role tunggal -->
    <div class="flex items-center gap-3 px-1 pt-6 pb-5" :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'justify-center px-0' : ''">
        @if (auth()->user() && (auth()->user()->isAdministrator() || count(auth()->user()->allRoles()) > 1 || count(auth()->user()->modules()) > 1))
            <x-common.app-switcher />
        @else
            @php
                $currentModule = \App\Helpers\MenuHelper::currentModule();
                $brandName = $currentModule['name'] ?? __('login.appName');
                $brandTagline = $currentModule['tagline'] ?? __('login.appTagline');
                $brandLogo = $currentModule['logo'] ?? '/assets/images/logo/logo-app.png';
            @endphp
            <a href="/" class="flex min-w-0 items-center gap-3">
                <img src="{{ $brandLogo }}" alt="{{ $brandName }}" width="40" height="40" class="size-10 shrink-0 rounded-xl object-cover shadow-theme-xs" />
                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="min-w-0">
                    <x-ui.tooltip :text="$brandName" side="bottom" align="start">
                        <span class="block truncate text-base leading-tight font-semibold text-gray-900 dark:text-white">{{ $brandName }}</span>
                    </x-ui.tooltip>
                    <x-ui.tooltip :text="$brandTagline" side="bottom" align="start">
                        <span class="block truncate text-xs leading-tight text-gray-500 dark:text-gray-400">{{ $brandTagline }}</span>
                    </x-ui.tooltip>
                </span>
            </a>
        @endif
    </div>

    <!-- Sidebar search -->
    <div x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="mb-5 px-1">
        <div class="relative">
            <svg class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
            <x-ui.input type="search" x-model="searchQuery" placeholder="{{ __('sidebar.search') }}" class="h-10 ps-9" aria-label="{{ __('sidebar.search') }}" />
        </div>
    </div>

    <!-- Navigation Menu -->
    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
        <nav class="mb-6">
            <div class="flex flex-col gap-4">
                @foreach ($menuGroups as $groupIndex => $menuGroup)
                    <div x-show="matchesGroup({{ $groupIndex }})">
                        @if ($groupIndex > 0)
                            <div class="my-5 border-t border-gray-200 dark:border-gray-800"></div>
                        @endif

                        @if ($menuGroup['title'])
                        <!-- Menu Group Title -->
                        <h2 class="mb-3 flex text-[13px] leading-[20px] font-normal text-gray-400 dark:text-gray-500"
                            :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                            'lg:justify-center' : 'justify-start'">
                            <template
                                x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                                <span>{{ __($menuGroup['title']) }}</span>
                            </template>
                            <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path fill-rule="evenodd" clip-rule="evenodd" d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z" fill="currentColor"/>
                                </svg>
                            </template>
                        </h2>
                        @endif

                        <!-- Menu Items -->
                        <ul class="flex flex-col gap-1">
                            @foreach ($menuGroup['items'] as $itemIndex => $item)
                                <li x-show="matchesSub(menuData[{{ $groupIndex }}][{{ $itemIndex }}])">
                                    @if (isset($item['subItems']))
                                        <!-- Menu Item with Submenu -->
                                        <button @click="toggleSubmenu({{ $groupIndex }}, {{ $itemIndex }})"
                                            class="menu-item group w-full"
                                            :class="[
                                                isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ?
                                                'menu-item-active' : 'menu-item-inactive',
                                                !$store.sidebar.isExpanded && !$store.sidebar.isHovered ?
                                                'xl:justify-center' : 'xl:justify-start'
                                            ]">

                                            <!-- Icon -->
                                            <span class="shrink-0 [&>svg]:size-5" :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ?
                                                    'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>

                                            <!-- Text -->
                                            <span
                                                x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                class="menu-item-text flex min-w-0 flex-1 items-center gap-2 text-start">
                                                <x-ui.tooltip :text="__($item['name'])" side="inline-end" align="start">
                                                    <span class="block min-w-0 truncate">{{ __($item['name']) }}</span>
                                                </x-ui.tooltip>
                                                @if (!empty($item['new']))
                                                    <span class="absolute ltr:right-10 rtl:left-10"
                                                        :class="isActive('{{ $item['path'] ?? '' }}') ?
                                                            'menu-dropdown-badge menu-dropdown-badge-active' :
                                                            'menu-dropdown-badge menu-dropdown-badge-inactive'">
                                                        {{ __('new') }}
                                                    </span>
                                                @endif
                                            </span>

                                            <!-- Chevron Down Icon -->
                                            <x-svg.chevron-down x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                class="ms-auto h-5 w-5 transition-transform duration-200"
                                                x-bind:class="{ 'rotate-180 text-brand-500': isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) }" />
                                        </button>

                                        <!-- Submenu -->
                                        <div x-show="(isSearchOpen({{ $groupIndex }}, {{ $itemIndex }}, menuData[{{ $groupIndex }}][{{ $itemIndex }}]) || isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }})) && ($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen)">
                                            <ul class="mt-2 space-y-1 ltr:ml-9 rtl:mr-9">
                                                @foreach ($item['subItems'] as $subItem)
                                                    <li x-show="matches('{{ __($subItem['name']) }}')">
                                                        <a href="{{ $subItem['path'] }}" @if(str_starts_with($subItem['path'], '/layout-')) target="_blank" @endif class="menu-dropdown-item"
                                                            :class="isActive('{{ $subItem['path'] }}') ?
                                                                'menu-dropdown-item-active' :
                                                                'menu-dropdown-item-inactive'">
                                                            <x-ui.tooltip :text="__($subItem['name'])" side="inline-end" align="start">
                                                                <span class="block min-w-0 truncate">{{ __($subItem['name']) }}</span>
                                                            </x-ui.tooltip>
                                                            <span class="flex items-center gap-1 ltr:ml-auto rtl:mr-auto">
                                                                @if (!empty($subItem['new']))
                                                                    <span
                                                                        :class="isActive('{{ $subItem['path'] }}') ?
                                                                            'menu-dropdown-badge menu-dropdown-badge-active' :
                                                                            'menu-dropdown-badge menu-dropdown-badge-inactive'">
                                                                        {{ __('new') }}
                                                                    </span>
                                                                @endif
                                                                @if (!empty($subItem['pro']))
                                                                    <span
                                                                        :class="isActive('{{ $subItem['path'] }}') ?
                                                                            'menu-dropdown-badge-pro menu-dropdown-badge-pro-active' :
                                                                            'menu-dropdown-badge-pro menu-dropdown-badge-pro-inactive'">
                                                                        {{ __('pro') }}
                                                                    </span>
                                                                @endif
                                                            </span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        <!-- Simple Menu Item -->
                                        <a href="{{ $item['path'] }}" @if(str_starts_with($item['path'], '/layout-')) target="_blank" @endif class="menu-item group"
                                            :class="[
                                                isActive('{{ $item['path'] }}') ? 'menu-item-active' :
                                                'menu-item-inactive',
                                                (!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                                                'xl:justify-center' :
                                                'justify-start'
                                            ]">

                                            <!-- Icon -->
                                            <span
                                                class="shrink-0 [&>svg]:size-5"
                                                :class="isActive('{{ $item['path'] }}') ? 'menu-item-icon-active' :
                                                    'menu-item-icon-inactive'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>

                                            <!-- Text -->
                                            <span
                                                x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                class="menu-item-text flex min-w-0 flex-1 items-center gap-2 text-start">
                                                <x-ui.tooltip :text="__($item['name'])" side="inline-end" align="start">
                                                    <span class="block min-w-0 truncate">{{ __($item['name']) }}</span>
                                                </x-ui.tooltip>
                                                @if (!empty($item['new']))
                                                    <span
                                                        class="ltr:ml-2 rtl:mr-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-brand-500 text-white">
                                                        {{ __('new') }}
                                                    </span>
                                                @endif
                                            </span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <p x-show="normalizedQuery && !menuData.some((group, gi) => matchesGroup(gi))" x-cloak
                    class="px-3 py-6 text-center text-sm text-gray-400 dark:text-gray-500">
                    {{ __('sidebar.searchEmpty') }}
                </p>
            </div>
        </nav>

    </div>
</aside>
