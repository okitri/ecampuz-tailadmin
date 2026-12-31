@php
    $institutions = ['BAN-PT', 'LAMEMBA', 'LAMDIK', 'LAMTEK', 'LAMERA', 'LAMSAMA'];
    $years = [2024, 2025, 2026, 2027];
    $auditees = [__('espmi.auditee.auditor'), __('espmi.auditee.auditee')];
@endphp

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 print:hidden"
    data-tour-step
    data-tour-title="{{ __('tour.espmi.filtersTitle') }}"
    data-tour-desc="{{ __('tour.espmi.filtersDesc') }}">
    <div>
        <x-ui.label for="espmi_filter_institution" class="mb-2">{{ __('espmi.filter.institution') }}</x-ui.label>
        <x-ui.combobox defaultValue="BAN-PT" @change="institutionFilter = $event.detail.value">
            <x-ui.combobox.input id="espmi_filter_institution" placeholder="{{ __('espmi.filter.institutionPlaceholder') }}" show-trigger />
            <x-ui.combobox.content>
                @foreach ($institutions as $institution)
                    <x-ui.combobox.item value="{{ $institution }}">{{ $institution }}</x-ui.combobox.item>
                @endforeach
            </x-ui.combobox.content>
        </x-ui.combobox>
    </div>

    <div>
        <x-ui.label for="espmi_filter_year" class="mb-2">{{ __('espmi.filter.year') }}</x-ui.label>
        <x-ui.combobox defaultValue="2026" @change="yearFilter = $event.detail.value">
            <x-ui.combobox.input id="espmi_filter_year" placeholder="{{ __('espmi.filter.yearPlaceholder') }}" show-trigger />
            <x-ui.combobox.content>
                @foreach ($years as $year)
                    <x-ui.combobox.item value="{{ $year }}">{{ $year }}</x-ui.combobox.item>
                @endforeach
            </x-ui.combobox.content>
        </x-ui.combobox>
    </div>

    <div class="sm:col-span-2 xl:col-span-1">
        <x-ui.label for="espmi_filter_auditee" class="mb-2">{{ __('espmi.filter.auditee') }}</x-ui.label>
        <x-ui.combobox :defaultValue="__('espmi.auditee.auditor')" @change="auditeeFilter = $event.detail.value">
            <x-ui.combobox.input id="espmi_filter_auditee" placeholder="{{ __('espmi.filter.auditeePlaceholder') }}" show-trigger />
            <x-ui.combobox.content>
                @foreach ($auditees as $auditee)
                    <x-ui.combobox.item value="{{ $auditee }}">{{ $auditee }}</x-ui.combobox.item>
                @endforeach
            </x-ui.combobox.content>
        </x-ui.combobox>
    </div>
</div>
