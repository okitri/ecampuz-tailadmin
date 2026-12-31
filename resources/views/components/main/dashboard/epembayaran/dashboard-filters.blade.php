@php
    $academicYears = ['2024/2025', '2025/2026', '2026/2027'];
    $semesters = [__('periode.semester.ganjil'), __('periode.semester.genap')];
@endphp

<div class="grid gap-4 sm:grid-cols-2 print:hidden"
    data-tour-step
    data-tour-title="{{ __('tour.epembayaran.filtersTitle') }}"
    data-tour-desc="{{ __('tour.epembayaran.filtersDesc') }}">
    <div>
        <x-ui.label for="epembayaran_filter_year" class="mb-2">{{ __('epembayaran.filter.academicYear') }}</x-ui.label>
        <x-ui.combobox defaultValue="2025/2026" @change="academicYearFilter = $event.detail.value">
            <x-ui.combobox.input id="epembayaran_filter_year" placeholder="{{ __('epembayaran.filter.academicYearPlaceholder') }}" show-trigger />
            <x-ui.combobox.content>
                @foreach ($academicYears as $year)
                    <x-ui.combobox.item value="{{ $year }}">{{ $year }}</x-ui.combobox.item>
                @endforeach
            </x-ui.combobox.content>
        </x-ui.combobox>
    </div>

    <div>
        <x-ui.label for="epembayaran_filter_semester" class="mb-2">{{ __('epembayaran.filter.semester') }}</x-ui.label>
        <x-ui.combobox :defaultValue="__('periode.semester.ganjil')" @change="semesterFilter = $event.detail.value">
            <x-ui.combobox.input id="epembayaran_filter_semester" placeholder="{{ __('epembayaran.filter.semesterPlaceholder') }}" show-trigger />
            <x-ui.combobox.content>
                @foreach ($semesters as $semester)
                    <x-ui.combobox.item value="{{ $semester }}">{{ $semester }}</x-ui.combobox.item>
                @endforeach
            </x-ui.combobox.content>
        </x-ui.combobox>
    </div>
</div>
