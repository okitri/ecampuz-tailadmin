@props([
    'icon',
    'label',
    'value',
    'caption',
    'color' => 'brand',
])
@php
    $stroke = fn ($inner) => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g>' . $inner . '</g></svg>';
    $icons = [
        'user-plus' => $stroke('<path d="M2 21a8 8 0 0 1 13.292-6"/><circle cx="10" cy="8" r="5"/><path d="M16 19h6"/><path d="M19 16v6"/>'),
        'clipboard-check' => $stroke('<rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>'),
        'clipboard-list' => $stroke('<rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/>'),
        'briefcase' => $stroke('<path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/>'),
        'wallet' => $stroke('<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>'),
        'credit-card' => $stroke('<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>'),
        'receipt' => $stroke('<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M14 8H8"/><path d="M16 12H8"/><path d="M13 16H8"/>'),
        'banknote' => $stroke('<rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/>'),
    ];
    $themes = [
        'brand' => 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
        'success' => 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500',
        'info' => 'bg-blue-light-50 text-blue-light-600 dark:bg-blue-light-500/15 dark:text-blue-light-400',
        'error' => 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500',
    ];
    $textThemes = [
        'brand' => 'text-brand-500 dark:text-brand-400',
        'success' => 'text-green-600 dark:text-green-500',
        'info' => 'text-blue-light-500 dark:text-blue-light-400',
        'error' => 'text-red-600 dark:text-red-500',
    ];
    $iconTheme = $themes[$color] ?? $themes['brand'];
    $textTheme = $textThemes[$color] ?? $textThemes['brand'];
@endphp

<div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
    <div class="flex items-center gap-2.5">
        <span class="flex size-9 shrink-0 items-center justify-center rounded-full {{ $iconTheme }}">{!! $icons[$icon] ?? '' !!}</span>
        <span class="text-sm font-semibold {{ $textTheme }}">{{ $label }}</span>
    </div>
    <p class="mt-3.5 text-[32px] leading-none font-semibold {{ $textTheme }}">{{ $value }}</p>
    <p class="mt-3.5 flex items-center gap-1.5 text-sm text-gray-400 dark:text-gray-500">
        <x-svg.info-circle class="size-4 shrink-0" />
        {{ $caption }}
    </p>
</div>
