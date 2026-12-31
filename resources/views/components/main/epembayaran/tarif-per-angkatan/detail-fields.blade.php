{{--
    Field detail Tarif per Angkatan (read-only) — layout section sama persis
    dengan form-fields (`form-section` bersama), nilai memakai format
    label–data halaman Profile (label kecil di atas, nilai medium di bawah)
    agar detail selalu sejajar dengan form tambahnya.
    Prop `tarifPerAngkatan` wajib diisi (dipakai halaman show).
--}}
@props(['tarifPerAngkatan'])

@php
    $labelClass = 'text-xs font-normal text-gray-500 sm:text-sm dark:text-gray-400';
    $valueClass = 'text-sm font-medium text-gray-800 sm:text-base dark:text-white/90';
    $display = fn ($value) => $value === null || $value === '' ? '—' : $value;
    $cicilanBadgeClass = $tarifPerAngkatan->skema_cicilan
        ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
        : 'bg-gray-100 text-gray-700 dark:bg-white/5 dark:text-gray-300';
@endphp

{{-- Periode Angkatan --}}
<x-main.epembayaran.tarif-per-angkatan.form-section :title="__('epembayaranTarifPerAngkatan.form.angkatanSection')">
    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranTarifPerAngkatan.table.angkatan') }}</p>
        <p class="{{ $valueClass }}">{{ $display($tarifPerAngkatan->angkatan) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranTarifPerAngkatan.table.jenisPembayaran') }}</p>
        <p class="{{ $valueClass }}">{{ $display($tarifPerAngkatan->jenis_pembayaran) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranTarifPerAngkatan.table.gelombang') }}</p>
        <p class="{{ $valueClass }}">{{ $display($tarifPerAngkatan->gelombang) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranTarifPerAngkatan.table.jalurMasuk') }}</p>
        <p class="{{ $valueClass }}">{{ $display($tarifPerAngkatan->jalur_masuk) }}</p>
    </div>
</x-main.epembayaran.tarif-per-angkatan.form-section>

{{-- Program & Jadwal --}}
<x-main.epembayaran.tarif-per-angkatan.form-section :title="__('epembayaranTarifPerAngkatan.form.programSection')">
    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranTarifPerAngkatan.table.programStudi') }}</p>
        <p class="{{ $valueClass }}">{{ $display($tarifPerAngkatan->program_studi) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranTarifPerAngkatan.table.waktuKuliah') }}</p>
        <p class="{{ $valueClass }}">{{ $display($tarifPerAngkatan->waktu_kuliah) }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranTarifPerAngkatan.table.pembayaranAwal') }}</p>
        <p class="{{ $valueClass }}">{{ $tarifPerAngkatan->pembayaran_awal?->format('d M Y') ?? '—' }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranTarifPerAngkatan.table.pembayaranAkhir') }}</p>
        <p class="{{ $valueClass }}">{{ $tarifPerAngkatan->pembayaran_akhir?->format('d M Y') ?? '—' }}</p>
    </div>
</x-main.epembayaran.tarif-per-angkatan.form-section>

{{-- Tarif & Cicilan --}}
<x-main.epembayaran.tarif-per-angkatan.form-section :title="__('epembayaranTarifPerAngkatan.form.tarifSection')">
    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranTarifPerAngkatan.table.tarif') }}</p>
        <p class="{{ $valueClass }}">{{ $tarifPerAngkatan->tarifFormatted() }}</p>
    </div>

    <div class="flex flex-col gap-1 sm:gap-2">
        <p class="{{ $labelClass }}">{{ __('epembayaranTarifPerAngkatan.table.skemaCicilan') }}</p>
        <p>
            <span class="inline-flex h-6 items-center rounded-lg px-2.5 py-0.5 text-xs font-medium whitespace-nowrap {{ $cicilanBadgeClass }}">{{ $tarifPerAngkatan->skemaLabel() }}</span>
        </p>
    </div>
</x-main.epembayaran.tarif-per-angkatan.form-section>
