{{--
    Tooltip teks terpotong — standar global project (lihat resources/js/ui/tooltip.js).
    Bungkus elemen ber-teks `truncate` dengan komponen ini; tooltip hanya muncul
    saat teks benar-benar terpotong. Isi trigger boleh berupa teks mentah
    (ditampilkan apa adanya) atau markup apa pun.
    Props: text (opsional — bila kosong, teks diambil dari trigger),
           side (top|bottom|left|right, default top), align (start|center|end).
--}}
@use('App\Support\TwMerge')
@props(['text' => null, 'side' => 'top', 'align' => 'center'])
<div data-slot="tooltip" data-ui-root
    x-data="uiTooltip({{ \Illuminate\Support\Js::from(['side' => $side, 'align' => $align]) }})"
    {{ $attributes->merge(['class' => 'contents']) }}>
    {{-- span (bukan div) agar aman di dalam flex/inline context seperti label menu sidebar --}}
    <span x-ref="trigger" tabindex="0" class="contents"
        @mouseenter="show()" @mouseleave="hide()"
        @focus="show()" @blur="hide()"
        @keydown="onTriggerKeydown($event)"
        @if ($text) data-tooltip-text="{{ $text }}" @endif
        x-bind:aria-describedby="open ? id : null">
        {{ $slot }}
    </span>

    <template x-teleport="body">
        <div x-show="open" x-cloak style="display: none; position: fixed; left: 0; top: 0; min-width: max-content; max-width: 20rem; transform: translate(0, -200%);" x-ref="wrapper" data-popper-content-wrapper>
            <div x-ref="content" role="tooltip"
                x-bind:id="id" x-bind:data-state="state" x-bind:data-open="open ? '' : null" data-state="closed"
                data-slot="tooltip-content" data-side="{{ $side }}" data-align="{{ $align }}"
                data-options="{{ json_encode(['side' => $side, 'align' => $align, 'sideOffset' => 6]) }}"
                class="{{ TwMerge::merge('z-99999 max-w-80 rounded-lg bg-gray-900 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-lg dark:bg-gray-700/95', $attributes->get('class')) }}"
                x-text="text"></div>
        </div>
    </template>
</div>
