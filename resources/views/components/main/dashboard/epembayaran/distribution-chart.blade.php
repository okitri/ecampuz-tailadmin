@php
    $chart = [
        'categories' => [
            __('epembayaran.distribution.types.tunai'),
            __('epembayaran.distribution.types.transfer'),
            __('epembayaran.distribution.types.va'),
            __('epembayaran.distribution.types.ewallet'),
            __('epembayaran.distribution.types.kartu'),
        ],
        'data' => [42, 128, 96, 35, 18],
        'seriesName' => __('epembayaran.distribution.series'),
    ];
@endphp

<div class="rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-4 shadow-theme-xs sm:px-6 sm:pt-6 dark:border-gray-800 dark:bg-white/3">
    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('epembayaran.distribution.title') }}</h3>
    <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ __('epembayaran.distribution.subtitle') }}</p>
    <div class="mt-4" data-dashboard-chart="epembayaran-distribution" data-config="{{ json_encode($chart) }}"></div>
</div>
