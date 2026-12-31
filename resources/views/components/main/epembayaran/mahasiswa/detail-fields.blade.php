{{--
    Field detail Mahasiswa (read-only) — format label–data halaman Profile
    (label kecil di atas, nilai medium di bawah) per section, grid maksimal
    3 kolom per baris (Form Complexity-Based Pattern, design-rules.md §4),
    sama persis dengan pola detail-fields Program Studi.
    Prop `mahasiswa` wajib diisi (dipakai halaman show).
--}}
@props(['mahasiswa'])

@php
    $labelClass = 'text-xs font-normal text-gray-500 sm:text-sm dark:text-gray-400';
    $valueClass = 'text-sm font-medium text-gray-800 sm:text-base dark:text-white/90';
    $display = fn ($value) => $value === null || $value === '' ? '—' : $value;
    $statusBadgeClass = $mahasiswa->status === 'aktif'
        ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
        : 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400';
@endphp

{{-- Identitas Mahasiswa --}}
<x-main.epembayaran.mahasiswa.detail-section :title="__('epembayaranMahasiswa.detailSectionIdentity')">
    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.name') }}</p>
        <p class="{{ $valueClass }}">{{ $display($mahasiswa->nama) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.nim') }}</p>
        <p class="{{ $valueClass }}">{{ $display($mahasiswa->nim) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.testNo') }}</p>
        <p class="{{ $valueClass }}">{{ $display($mahasiswa->no_tes) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.regNo') }}</p>
        <p class="{{ $valueClass }}">{{ $display($mahasiswa->no_pendaftaran) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.status') }}</p>
        <p>
            <span class="inline-flex h-6 items-center rounded-lg px-2.5 py-0.5 text-xs font-medium whitespace-nowrap {{ $statusBadgeClass }}">{{ $mahasiswa->statusLabel() }}</span>
        </p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.periode') }}</p>
        <p>
            <span class="inline-flex h-6 items-center rounded-lg bg-gray-100 px-2.5 py-0.5 text-xs font-medium whitespace-nowrap text-gray-700 dark:bg-white/5 dark:text-gray-300">{{ $display($mahasiswa->periode) }}</span>
        </p>
    </div>
</x-main.epembayaran.mahasiswa.detail-section>

{{-- Program Studi --}}
<x-main.epembayaran.mahasiswa.detail-section :title="__('epembayaranMahasiswa.table.programStudi')">
    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.programStudi') }}</p>
        <p class="{{ $valueClass }}">{{ $display($mahasiswa->program_studi) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.level') }}</p>
        <p>
            @if ($mahasiswa->jenjang)
                <span class="inline-flex h-6 items-center rounded-lg bg-brand-50 px-2.5 py-0.5 text-xs font-medium whitespace-nowrap text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">{{ $mahasiswa->jenjang }}</span>
            @else
                <span class="{{ $valueClass }}">—</span>
            @endif
        </p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.faculty') }}</p>
        <p>
            @if ($mahasiswa->fakultas)
                <span class="inline-flex h-6 items-center rounded-lg bg-gray-100 px-2.5 py-0.5 text-xs font-medium whitespace-nowrap text-gray-700 dark:bg-white/5 dark:text-gray-300">{{ $mahasiswa->fakultas }}</span>
            @else
                <span class="{{ $valueClass }}">—</span>
            @endif
        </p>
    </div>
</x-main.epembayaran.mahasiswa.detail-section>

{{-- Pendaftaran & UKT --}}
<x-main.epembayaran.mahasiswa.detail-section :title="__('epembayaranMahasiswa.detailSectionEntry')">
    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.gelombang') }}</p>
        <p class="{{ $valueClass }}">{{ $display($mahasiswa->gelombang) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.jalur') }}</p>
        <p>
            <span class="inline-flex h-6 items-center rounded-lg bg-gray-100 px-2.5 py-0.5 text-xs font-medium whitespace-nowrap text-gray-700 dark:bg-white/5 dark:text-gray-300">{{ $display($mahasiswa->jalur) }}</span>
        </p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.waktuKuliah') }}</p>
        <p class="{{ $valueClass }}">{{ $display($mahasiswa->waktu_kuliah) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranMahasiswa.table.ukt') }}</p>
        <p class="{{ $valueClass }}">{{ $display($mahasiswa->ukt) }}</p>
    </div>
</x-main.epembayaran.mahasiswa.detail-section>
