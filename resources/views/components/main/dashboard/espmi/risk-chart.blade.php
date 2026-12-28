@php
    $chart = [
        'categories' => [__('espmi.risk.high'), __('espmi.risk.medium'), __('espmi.risk.low')],
        'data' => [3, 4, 1],
    ];
@endphp

<div class="rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-4 shadow-theme-xs sm:px-6 sm:pt-6 dark:border-gray-800 dark:bg-white/3">
    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('espmi.risk.title') }}</h3>
    <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ __('espmi.risk.subtitle') }}</p>
    <div class="mt-4" data-dashboard-chart="espmi-risk" data-config="{{ json_encode($chart) }}"></div>
    <p class="mt-1 text-center text-sm text-gray-500 dark:text-gray-400">{{ __('espmi.risk.axis') }}</p>
</div>
