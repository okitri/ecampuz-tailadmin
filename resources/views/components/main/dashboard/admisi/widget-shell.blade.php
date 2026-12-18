{{--
    Customizable dashboard widget wrapper (see design-rules.md §4 "Kostumasi Dashboard").
    Props: id (stable widget key), defaultSpan (1-4), title (label for the hidden-cards bar).
    Must be used inside the dashboard customizer Alpine scope (pages/dashboard/index.blade.php).
--}}
@props([
    'id',
    'defaultSpan' => 1,
    'title' => '',
])
<div class="dashboard-widget relative rounded-2xl"
    data-widget-id="{{ $id }}" data-title="{{ $title }}"
    x-show="!widgets['{{ $id }}']?.hidden"
    :data-span="widgets['{{ $id }}']?.span ?? {{ $defaultSpan }}"
    :draggable="customize && handleId === '{{ $id }}'"
    :class="dragId === '{{ $id }}' ? 'rotate-1 shadow-xl z-30 cursor-grabbing' : (customize ? 'outline-1 outline-dashed outline-gray-300 dark:outline-gray-600' : '')"
    @dragstart="dragStart($event, '{{ $id }}')"
    @dragend="dragEnd()">

    {{-- Customize toolbar --}}
    <div x-show="customize" x-cloak class="absolute -top-3 start-3 end-3 z-20 flex items-start justify-between">
        <div class="inline-flex items-center rounded-lg border border-gray-200 bg-white p-0.5 shadow-theme-xs dark:border-gray-700 dark:bg-gray-800">
            @foreach ([1, 2, 3, 4] as $n)
                <button type="button" @click="setSpan('{{ $id }}', {{ $n }})"
                    :class="(widgets['{{ $id }}']?.span ?? {{ $defaultSpan }}) === {{ $n }} ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900' : 'text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white'"
                    class="flex size-6 items-center justify-center rounded-md text-xs font-medium transition-colors">{{ $n }}</button>
            @endforeach
        </div>

        <div class="flex items-center gap-1.5">
            <button type="button" title="{{ __('dashboard.customize.drag') }}" aria-label="{{ __('dashboard.customize.drag') }}"
                @mousedown="handleId = '{{ $id }}'" @mouseup="handleId = null"
                class="flex size-7 cursor-grab items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 shadow-theme-xs transition-colors hover:text-gray-800 active:cursor-grabbing dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:text-gray-200">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="9" cy="12" r="1.6" /><circle cx="9" cy="5" r="1.6" /><circle cx="9" cy="19" r="1.6" /><circle cx="15" cy="12" r="1.6" /><circle cx="15" cy="5" r="1.6" /><circle cx="15" cy="19" r="1.6" /></svg>
            </button>
            <button type="button" title="{{ __('dashboard.customize.hide') }}" aria-label="{{ __('dashboard.customize.hide') }}"
                @click="hide('{{ $id }}')"
                class="flex size-7 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 shadow-theme-xs transition-colors hover:text-error-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:text-error-500">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18" /><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" /><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /><line x1="10" x2="10" y1="11" y2="17" /><line x1="14" x2="14" y1="11" y2="17" /></svg>
            </button>
        </div>
    </div>

    <div class="transition-all duration-200" :class="customize ? 'pt-9' : ''">
        {{ $slot }}
    </div>
</div>
