{{--
    Layout App Showcase — halaman pemilih modul setelah login (role multi-modul).
    Seperti layouts.app tetapi tanpa sidebar: header tenant + periode aktif +
    user di atas, konten bebas di bawah, footer copyright.
    Store Alpine (theme/sidebar) dimuat sama seperti layouts.app agar
    toggler tema dan dropdown user berfungsi.
--}}
<!DOCTYPE html>
<html lang="en" dir="ltr" class="h-full bg-gray-50 dark:bg-gray-900">

<head>
    <script>
        (function () {
            if (localStorage.getItem('dir') === 'rtl') document.documentElement.setAttribute('dir', 'rtl');
        })();
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('layouts.head-meta')

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                init() {
                    const savedTheme = localStorage.getItem('theme');
                    this.theme = savedTheme === 'dark' ? 'dark' : 'light';
                    this.updateTheme();
                },
                theme: 'light',
                resolvedTheme: 'light',
                set(value) {
                    value = value === 'dark' ? 'dark' : 'light';
                    this.theme = value;
                    localStorage.setItem('theme', value);
                    this.updateTheme();
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: value }));
                },
                toggle() {
                    this.set(this.resolvedTheme === 'dark' ? 'light' : 'dark');
                },
                updateTheme() {
                    const html = document.documentElement;
                    const isDark = this.theme === 'dark';
                    if (isDark) {
                        html.classList.add('dark');
                    } else {
                        html.classList.remove('dark');
                    }

                    this.resolvedTheme = isDark ? 'dark' : 'light';
                    html.setAttribute('data-color-scheme', this.resolvedTheme);
                    html.dataset['theme'] = this.resolvedTheme;
                    html.style.colorScheme = this.resolvedTheme;
                    if (document.body) {
                        document.body.dataset['theme'] = this.resolvedTheme;
                        document.body.style.colorScheme = this.resolvedTheme;
                    }
                }
            });

            Alpine.store('sidebar', {
                isExpanded: false,
                isMobileOpen: false,
                isHovered: false,

                init() {
                    const savedState = localStorage.getItem('sidebarExpanded');
                    if (window.innerWidth >= 1280) {
                        this.isExpanded = savedState === null ? true : savedState === 'true';
                    } else {
                        this.isExpanded = false;
                    }
                    this.isMobileOpen = false;

                    window.addEventListener('resize', () => {
                        this.handleResize();
                    });
                },

                handleResize() {
                    if (window.innerWidth < 1280) {
                        if (this.isMobileOpen) {
                            this.isMobileOpen = false;
                        }
                    } else {
                        this.isMobileOpen = false;
                        const savedState = localStorage.getItem('sidebarExpanded');
                        this.isExpanded = savedState === null ? true : savedState === 'true';
                    }
                },

                toggleExpanded() {
                    this.isExpanded = !this.isExpanded;
                    this.isMobileOpen = false;

                    if (window.innerWidth >= 1280) {
                        localStorage.setItem('sidebarExpanded', this.isExpanded);
                    }
                },

                toggleMobileOpen() {
                    this.isMobileOpen = !this.isMobileOpen;
                },

                setMobileOpen(val) {
                    this.isMobileOpen = val;
                },

                setHovered(val) {
                    if (window.innerWidth >= 1280 && !this.isExpanded) {
                        this.isHovered = val;
                    }
                }
            });
        });
    </script>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const isDark = savedTheme === 'dark';
            if (isDark) {
                document.documentElement.classList.add('dark');
                document.documentElement.setAttribute('data-color-scheme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.setAttribute('data-color-scheme', 'light');
            }
        })();
    </script>
</head>

<body x-data class="flex min-h-screen flex-col">

    {{-- Header showcase: tenant/brand, periode aktif, tema, dropdown user.
         Varian Administrator memakai brand eCampuz + tombol bantuan. --}}
    <header class="sticky top-0 z-50 flex w-full shrink-0 items-center justify-between border-b border-gray-200 bg-white px-4 py-3 sm:px-6 dark:border-gray-800 dark:bg-gray-900">
        @if (auth()->user()?->isAdministrator())
            <div class="flex items-center gap-3">
                <img src="/assets/images/logo/logo-ecampuz.png" alt="{{ __('login.brandName') }}" width="40" height="40" class="size-10 shrink-0 rounded-xl object-cover" />
                <span>
                    <span class="block text-base leading-tight font-semibold text-gray-900 dark:text-white">{{ __('login.brandName') }}</span>
                    <span class="block text-xs leading-tight text-gray-500 dark:text-gray-400">{{ __('login.brandTagline') }}</span>
                </span>
            </div>
        @else
            <div class="flex items-center gap-2.5">
                <img src="/assets/images/logo/logo-ski.png" alt="{{ __('login.tenantShort') }}" width="28" height="40" class="h-6 w-auto shrink-0 rounded-md object-cover" />
                <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('login.tenantName') }}</span>
            </div>
        @endif

        <div class="flex items-center gap-2 sm:gap-3">
            @if (auth()->user()?->isAdministrator())
                <a href="https://wa.me/6281370000475" target="_blank" rel="noopener noreferrer" class="hidden items-center gap-2 rounded-full border border-gray-300 px-3.5 py-2 text-sm font-medium text-gray-800 transition-colors hover:border-gray-400 hover:bg-gray-50 sm:inline-flex dark:border-gray-700 dark:text-white/90 dark:hover:border-gray-600 dark:hover:bg-white/5">
                    <x-svg.headset class="size-4" />
                    {{ __('apps.needHelp') }}
                </a>
            @endif

            @if (! empty($activePeriodeLabel))
                <span class="hidden items-center rounded-full bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-600 lg:inline-flex dark:bg-white/5 dark:text-gray-300">{{ $activePeriodeLabel }}</span>
            @endif
            <span class="hidden h-6 w-px bg-gray-200 xl:block dark:bg-gray-800"></span>

            {{-- Theme toggler: markup sama persis dengan header dashboard modul. --}}
            <x-ui.button variant="ghost" size="icon" class="text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white" aria-label="Toggle theme" @click="$store.theme.toggle()">
                <x-svg.sun x-show="$store.theme.resolvedTheme === 'dark'" class="size-5" />
                <x-svg.moon x-show="$store.theme.resolvedTheme !== 'dark'" class="size-5" />
            </x-ui.button>

            <x-header.user-dropdown />
        </div>
    </header>

    <main class="mx-auto w-full max-w-(--breakpoint-2xl) flex-1 px-4 py-8 md:px-6 md:py-10">
        @yield('content')
    </main>

    <footer class="px-4 py-6 text-center">
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('apps.footer') }}</p>
    </footer>

</body>

@stack('scripts')

</html>
