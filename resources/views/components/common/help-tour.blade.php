{{--
    Tombol bantuan halaman — ikon `?` di samping kiri tombol aksi page header.
    Standar: tombol ini membuka tour terpandu untuk halaman/menu terkait
    (engine di resources/js/ui/tour.js; langkah ditandai `data-tour-step`,
    `data-tour-title`, `data-tour-desc` di elemen yang disorot).
--}}
@props(['label' => null])

@php
    $helpLabel = $label ?? __('tour.help');
@endphp

<x-ui.button variant="ghost" size="icon-sm"
    class="text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300"
    data-tour-trigger
    data-tour-prev="{{ __('tour.prev') }}"
    data-tour-next="{{ __('tour.next') }}"
    data-tour-done="{{ __('tour.done') }}"
    data-tour-close="{{ __('tour.close') }}"
    data-tour-step-of="{{ __('tour.stepOf') }}"
    aria-label="{{ $helpLabel }}"
    title="{{ $helpLabel }}">
    <x-svg.info-circle class="size-5" />
</x-ui.button>
