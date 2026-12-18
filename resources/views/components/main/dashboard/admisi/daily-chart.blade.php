@php
    $chart = [
        'categories' => ['03/12', '04/12', '05/12', '06/12', '07/12', '08/12', '09/12'],
        'data' => [5, 5, 0, 10, 10, 5, 0],
        'seriesName' => __('dashboard.daily.series'),
    ];
@endphp

<div class="rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-4 shadow-theme-xs sm:px-6 sm:pt-6 dark:border-gray-800 dark:bg-white/3">
    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('dashboard.daily.title') }}</h3>
    <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ __('dashboard.daily.subtitle') }}</p>
    <div class="mt-4" data-dashboard-chart="admisi-daily" data-config="{{ json_encode($chart) }}"></div>
</div>
