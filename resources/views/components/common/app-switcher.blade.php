{{--
    App switcher sidebar — tampil di samping logo saat sidebar terbuka/hover.
    Daftar modul mengikuti ROLE AKTIF saja (bukan gabungan semua role):
    Admin Admisi hanya eAdmisi, Admin SPMI hanya eSPMI. Khusus Administrator
    seluruh katalog paket ditampilkan (termasuk modul yang belum ada sebagai
    item disabled), persis seperti halaman showcase /apps.
    Perpindahan ke modul role lain dilakukan lewat menu "Ubah Peran" di
    dropdown profil. Brand yang ditampilkan mengikuti modul yang sedang
    dibuka dari path (MenuHelper::currentModuleKey(): espmi/epembayaran/
    eportal/eadmisi), fallback ke modul pertama role aktif. Definisi modul
    dibaca dari AppsController::catalog() (key + logo per modul).
--}}
@php
    $user = auth()->user();
    $isAdministrator = $user?->isAdministrator() ?? false;

    $modules = $user
        ? collect(app(\App\Http\Controllers\AppsController::class)->catalog())
            ->filter(fn (array $m) => $isAdministrator || ($m['implemented'] && $user->hasModuleAccess($m['key'])))
            ->values()
            ->all()
        : [];

    $currentKey = \App\Helpers\MenuHelper::currentModuleKey() ?? 'eadmisi';
    $current = collect($modules)->firstWhere('key', $currentKey) ?? ($modules[0] ?? null);
@endphp

@if ($current)
    <x-ui.dropdown-menu>
        <x-ui.dropdown-menu.trigger class="group flex min-w-0 flex-1 items-center gap-3 rounded-xl px-1 py-1 text-start transition-colors hover:bg-gray-50 dark:hover:bg-white/5">
            <img src="{{ $current['logo'] }}" alt="{{ $current['name'] }}" width="40" height="40" class="size-10 shrink-0 rounded-xl object-cover shadow-theme-xs" />
            <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="min-w-0 flex-1">
                <x-ui.tooltip :text="$current['name']" side="bottom" align="start">
                    <span class="block truncate text-base leading-tight font-semibold text-gray-900 dark:text-white">{{ $current['name'] }}</span>
                </x-ui.tooltip>
                <x-ui.tooltip :text="$current['tagline']" side="bottom" align="start">
                    <span class="block truncate text-xs leading-tight text-gray-500 dark:text-gray-400">{{ $current['tagline'] }}</span>
                </x-ui.tooltip>
            </span>
            <x-svg.chevrons-up-down x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="size-4 shrink-0 text-gray-400 transition-colors group-hover:text-gray-600 dark:text-gray-500 dark:group-hover:text-gray-300" />
        </x-ui.dropdown-menu.trigger>

        <x-ui.dropdown-menu.content align="start" side="bottom" :side-offset="6" class="w-60 p-2">
            <p class="px-2.5 pt-1.5 pb-2 text-xs font-medium tracking-wide text-gray-400 uppercase dark:text-gray-500">{{ __('apps.activeModulesTitle') }}</p>

            <div class="{{ $isAdministrator ? 'max-h-80 overflow-y-auto custom-scrollbar pe-0.5' : '' }}">
                @foreach ($modules as $module)
                    @php
                        $isActive = $module['key'] === $currentKey;
                        $clickable = $module['implemented'] && $module['path'];
                    @endphp

                    @if ($clickable)
                        <x-ui.dropdown-menu.item to="{{ $module['path'] }}"
                            class="{{ $isActive ? 'bg-brand-50 dark:bg-brand-500/15' : '' }}">
                            <img src="{{ $module['logo'] }}" alt="{{ $module['name'] }}" width="32" height="32" class="size-8 shrink-0 rounded-lg object-cover" />
                            <span class="min-w-0 flex-1">
                                <x-ui.tooltip :text="$module['name']" side="inline-end" align="start">
                                    <span class="block truncate text-sm font-medium {{ $isActive ? 'text-brand-600 dark:text-brand-400' : 'text-gray-700 dark:text-gray-300' }}">{{ $module['name'] }}</span>
                                </x-ui.tooltip>
                                <x-ui.tooltip :text="$module['tagline']" side="inline-end" align="start">
                                    <span class="block truncate text-xs text-gray-400 dark:text-gray-500">{{ $module['tagline'] }}</span>
                                </x-ui.tooltip>
                            </span>
                            @if ($isActive)
                                <x-svg.check class="size-4 shrink-0 text-brand-500" />
                            @endif
                        </x-ui.dropdown-menu.item>
                    @else
                        {{-- Modul katalog yang belum ada: tampil disabled seperti di showcase. --}}
                        <div role="menuitem" aria-disabled="true" title="{{ __('apps.notAvailable') }}"
                            class="flex cursor-not-allowed items-center gap-2.5 rounded-lg px-3 py-2.5 opacity-60 select-none">
                            <img src="{{ $module['logo'] }}" alt="{{ $module['name'] }}" width="32" height="32" class="size-8 shrink-0 rounded-lg object-cover" />
                            <span class="min-w-0 flex-1">
                                <x-ui.tooltip :text="$module['name']" side="inline-end" align="start">
                                    <span class="block truncate text-sm font-medium text-gray-700 dark:text-gray-300">{{ $module['name'] }}</span>
                                </x-ui.tooltip>
                                <x-ui.tooltip :text="$module['tagline']" side="inline-end" align="start">
                                    <span class="block truncate text-xs text-gray-400 dark:text-gray-500">{{ $module['tagline'] }}</span>
                                </x-ui.tooltip>
                            </span>
                        </div>
                    @endif
                @endforeach
            </div>

            <x-ui.dropdown-menu.separator class="my-1.5" />

            <x-ui.dropdown-menu.item to="{{ route('apps.index') }}" class="text-gray-500 dark:text-gray-400">
                <x-svg.layout-grid class="size-4" />
                {{ __('apps.allModules') }}
            </x-ui.dropdown-menu.item>
        </x-ui.dropdown-menu.content>
    </x-ui.dropdown-menu>
@endif
