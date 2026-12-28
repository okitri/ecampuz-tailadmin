@props([
    'variant' => 'standard',
])

@php
    $isSub = $variant === 'sub';
    $chart = [
        'categories' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10],
        'data' => $isSub ? [30, 50, 60, 50, 70, 75, 80, 80, 80, 90] : [30, 50, 60, 50, 70, 75, 80, 80, 80, 90],
        'seriesName' => __('espmi.average.series'),
    ];
    $selectClass = 'h-9 w-auto rounded-lg border border-gray-300 bg-white py-1.5 ps-3 pe-8 text-sm font-normal text-gray-800 shadow-theme-xs transition-colors outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90';
@endphp

<div class="rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-4 shadow-theme-xs sm:px-6 sm:pt-6 dark:border-gray-800 dark:bg-white/3">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('espmi.average.title') }}</h3>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ $isSub ? __('espmi.average.bySubStandard') : __('espmi.average.byStandard') }}</p>
        </div>
        <select aria-label="{{ __('espmi.average.title') }}" class="{{ $selectClass }} print:hidden">
            <option value="evaluasi-diri" selected>{{ __('espmi.average.selfEvaluation') }}</option>
            <option value="ami">AMI</option>
            <option value="akreditasi">Akreditasi</option>
        </select>
    </div>
    <div class="mt-4" data-dashboard-chart="espmi-average" data-config="{{ json_encode($chart) }}"></div>
</div>
