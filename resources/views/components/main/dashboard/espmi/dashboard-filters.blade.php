@php
    $selectClass = 'h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs transition-colors outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 focus-visible:border-brand-300 focus-visible:ring-3 focus-visible:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40 dark:focus-visible:border-brand-500/40 print:hidden';
    $institutions = ['BAN-PT', 'LAMEMBA', 'LAMDIK', 'LAMTEK', 'LAMERA', 'LAMSAMA'];
    $years = [2024, 2025, 2026, 2027];
    $auditees = [__('espmi.auditee.auditor'), __('espmi.auditee.auditee')];
@endphp

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <div>
        <x-ui.label for="espmi_filter_institution" class="mb-2">{{ __('espmi.filter.institution') }}</x-ui.label>
        <select id="espmi_filter_institution" x-model="institutionFilter" class="{{ $selectClass }}">
            <option value="">{{ __('espmi.filter.institutionPlaceholder') }}</option>
            @foreach ($institutions as $institution)
                <option value="{{ $institution }}" {{ $institution === 'BAN-PT' ? 'selected' : '' }}>{{ $institution }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <x-ui.label for="espmi_filter_year" class="mb-2">{{ __('espmi.filter.year') }}</x-ui.label>
        <select id="espmi_filter_year" x-model="yearFilter" class="{{ $selectClass }}">
            <option value="">{{ __('espmi.filter.yearPlaceholder') }}</option>
            @foreach ($years as $year)
                <option value="{{ $year }}" {{ $year === 2026 ? 'selected' : '' }}>{{ $year }}</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-2 xl:col-span-1">
        <x-ui.label for="espmi_filter_auditee" class="mb-2">{{ __('espmi.filter.auditee') }}</x-ui.label>
        <select id="espmi_filter_auditee" x-model="auditeeFilter" class="{{ $selectClass }}">
            <option value="">{{ __('espmi.filter.auditeePlaceholder') }}</option>
            @foreach ($auditees as $auditee)
                <option value="{{ $auditee }}" {{ $auditee === __('espmi.auditee.auditor') ? 'selected' : '' }}>{{ $auditee }}</option>
            @endforeach
        </select>
    </div>
</div>
