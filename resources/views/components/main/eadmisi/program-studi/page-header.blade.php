<div class="flex flex-wrap items-start justify-between gap-3 print:hidden">
    <div>
        <h1 class="flex items-center gap-2.5 text-xl font-semibold text-gray-900 dark:text-white/90">
            <x-svg.graduation-cap class="size-6 shrink-0 text-gray-900 dark:text-white/90" />
            {{ __('programStudi.title') }}
        </h1>
        <nav aria-label="Breadcrumb" class="mt-1">
            <ol class="flex items-center gap-1.5 text-sm">
                <li>
                    <a href="{{ route('dashboard') }}" class="text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">{{ __('sidebar.items.dashboard') }}</a>
                </li>
                <li aria-hidden="true">
                    <x-svg.chevron-right class="size-4 text-gray-400 rtl:rotate-180 dark:text-gray-500" />
                </li>
                <li class="text-gray-400 dark:text-gray-500" aria-current="page">{{ __('programStudi.breadcrumb') }}</li>
            </ol>
        </nav>
    </div>

    <div class="flex items-center gap-2">
        <x-ui.button variant="ghost" size="icon-sm" class="text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300" aria-label="{{ __('programStudi.help') }}" title="{{ __('programStudi.help') }}">
            <x-svg.info-circle class="size-5" />
        </x-ui.button>
        <x-ui.button as="a" href="{{ route('program-studi.create') }}" size="sm" class="gap-1.5 rounded-lg px-4">
            <x-svg.plus class="size-4" />
            {{ __('programStudi.add') }}
        </x-ui.button>
    </div>
</div>
