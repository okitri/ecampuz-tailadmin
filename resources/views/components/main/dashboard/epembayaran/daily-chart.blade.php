@php
    $chart = [
        'categories' => ['22/12', '23/12', '24/12', '25/12', '26/12', '27/12', '28/12'],
        'data' => [12500000, 18750000, 9800000, 21300000, 25600000, 16900000, 22400000],
        'seriesName' => __('epembayaran.daily.series'),
    ];
@endphp

<div class="rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-4 shadow-theme-xs sm:px-6 sm:pt-6 dark:border-gray-800 dark:bg-white/3">
    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('epembayaran.daily.title') }}</h3>
    <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ __('epembayaran.daily.subtitle') }}</p>
    <div class="mt-4" data-dashboard-chart="epembayaran-daily" data-config="{{ json_encode($chart) }}"></div>
</div>
