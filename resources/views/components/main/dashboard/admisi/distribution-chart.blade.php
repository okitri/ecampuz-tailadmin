@php
    $chart = [
        'categories' => [
            __('dashboard.track.achievement'),
            __('dashboard.track.independent'),
            __('dashboard.track.snbp'),
            __('dashboard.track.transfer'),
        ],
        'data' => [9, 20, 5, 1],
        'seriesName' => __('dashboard.distribution.series'),
    ];
@endphp

<div class="rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-4 shadow-theme-xs sm:px-6 sm:pt-6 dark:border-gray-800 dark:bg-white/3">
    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('dashboard.distribution.title') }}</h3>
    <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ __('dashboard.distribution.subtitle') }}</p>
    <div class="mt-4" data-dashboard-chart="admisi-distribution" data-config="{{ json_encode($chart) }}"></div>
</div>
