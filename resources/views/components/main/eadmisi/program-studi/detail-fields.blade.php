{{--
    Field detail Program Studi (read-only) — layout section sama persis dengan
    form-fields (`form-section` bersama), nilai memakai format label–data
    halaman Profile (label kecil di atas, nilai medium di bawah) agar detail
    selalu sejajar dengan form tambahnya.
    Prop `programStudi` wajib diisi (dipakai halaman show).
--}}
@props(['programStudi'])

@php
    $labelClass = 'text-xs font-normal text-gray-500 sm:text-sm dark:text-gray-400';
    $valueClass = 'text-sm font-medium text-gray-800 sm:text-base dark:text-white/90';
    $display = fn ($value) => $value === null || $value === '' ? '—' : $value;
@endphp

{{-- Kode & Label --}}
<x-main.eadmisi.program-studi.form-section :title="__('programStudi.form.codeSection')">
    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('programStudi.form.code') }}</p>
        <p class="{{ $valueClass }}">{{ $display($programStudi->kode) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('programStudi.form.labelNim') }}</p>
        <p class="{{ $valueClass }}">{{ $display($programStudi->label_nim) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('programStudi.form.labelRegNo') }}</p>
        <p class="{{ $valueClass }}">{{ $display($programStudi->label_no_pendaftaran) }}</p>
    </div>
</x-main.eadmisi.program-studi.form-section>

{{-- Identitas Program Studi --}}
<x-main.eadmisi.program-studi.form-section :title="__('programStudi.form.identitySection')">
    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('programStudi.form.name') }}</p>
        <p class="{{ $valueClass }}">{{ $display($programStudi->nama) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('programStudi.form.jurusan') }}</p>
        <p class="{{ $valueClass }}">{{ $display($programStudi->jurusan) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('programStudi.form.level') }}</p>
        <p class="{{ $valueClass }}">{{ $display($programStudi->jenjang) }}</p>
    </div>
</x-main.eadmisi.program-studi.form-section>

{{-- Status & Pengaturan --}}
<x-main.eadmisi.program-studi.form-section :title="__('programStudi.form.settingsSection')">
    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('programStudi.form.program') }}</p>
        <p class="{{ $valueClass }}">{{ $display($programStudi->program) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('programStudi.form.kelompok') }}</p>
        <p class="{{ $valueClass }}">{{ $display($programStudi->kelompok) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('programStudi.form.passingGrade') }}</p>
        <p class="{{ $valueClass }}">{{ $display($programStudi->passing_grade) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('programStudi.form.isActive') }}</p>
        <p>
            <span class="inline-flex h-6 items-center rounded-lg px-2.5 py-0.5 text-xs font-medium whitespace-nowrap {{ $programStudi->is_active ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500' : 'bg-gray-100 text-gray-700 dark:bg-white/5 dark:text-gray-300' }}">{{ $programStudi->statusLabel() }}</span>
        </p>
    </div>
</x-main.eadmisi.program-studi.form-section>
