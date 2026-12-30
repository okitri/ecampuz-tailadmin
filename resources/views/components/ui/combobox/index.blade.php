{{-- Combobox root — behaviour in resources/js/ui/combobox.js. Compose with input / content / item / empty. Dispatches `change` with { value }.
     Props: defaultValue (nilai awal statis, mis. dari PHP/model) atau
     valueExpr (ekspresi Alpine untuk nilai awal reaktif, mis. $store.preferences.rowActions). --}}
@props(['defaultValue' => null, 'valueExpr' => null])
<div data-slot="combobox" data-ui-root x-data="uiCombobox({ value: {{ $valueExpr ?? \Illuminate\Support\Js::from($defaultValue) }} })" {{ $attributes->merge(['class' => 'contents']) }}>{{ $slot }}</div>
