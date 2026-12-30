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
@endphp

<div class="rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-4 shadow-theme-xs sm:px-6 sm:pt-6 dark:border-gray-800 dark:bg-white/3">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('espmi.average.title') }}</h3>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ $isSub ? __('espmi.average.bySubStandard') : __('espmi.average.byStandard') }}</p>
        </div>
        <div class="w-44 print:hidden" x-data="{ averageMode: 'evaluasi-diri' }">
            <x-ui.combobox defaultValue="evaluasi-diri" @change="averageMode = $event.detail.value">
                <x-ui.combobox.input aria-label="{{ __('espmi.average.title') }}" placeholder="{{ __('espmi.average.selfEvaluation') }}" show-trigger class="h-9" />
                <x-ui.combobox.content>
                    <x-ui.combobox.item value="evaluasi-diri">{{ __('espmi.average.selfEvaluation') }}</x-ui.combobox.item>
                    <x-ui.combobox.item value="ami">AMI</x-ui.combobox.item>
                    <x-ui.combobox.item value="akreditasi">Akreditasi</x-ui.combobox.item>
                </x-ui.combobox.content>
            </x-ui.combobox>
        </div>
    </div>
    <div class="mt-4" data-dashboard-chart="espmi-average" data-config="{{ json_encode($chart) }}"></div>
</div>
