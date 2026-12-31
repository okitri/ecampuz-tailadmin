{{--
    Field form Tarif per Angkatan — dipakai halaman create & edit (new page,
    Form Complexity-Based Pattern di design-rules.md §4: 10 field / 3 section).
    State form Alpine (`form`, `formErrors`) dimiliki halaman; komponen ini
    murni Blade + x-model. Layout section memakai `form-section` bersama
    dengan detail-fields agar layout form dan detail selalu identik.
    Prop `tarifPerAngkatan` = null (create) atau model (edit).
--}}
@props(['tarifPerAngkatan' => null])

@php
    $fieldError = 'mt-1.5 text-xs text-error-500';
@endphp

{{-- Periode Angkatan --}}
<x-main.epembayaran.tarif-per-angkatan.form-section :title="__('epembayaranTarifPerAngkatan.form.angkatanSection')">
        <div>
            <x-ui.label for="tarif_angkatan" class="mb-2">{{ __('epembayaranTarifPerAngkatan.table.angkatan') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="tarif_angkatan" x-ref="angkatanInput" x-model="form.angkatan"
                placeholder="{{ __('epembayaranTarifPerAngkatan.form.angkatanPlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.angkatan ? 'true' : null" />
            <p class="{{ $fieldError }}" x-show="formErrors.angkatan" x-cloak x-text="formErrors.angkatan"></p>
        </div>

        <div>
            <x-ui.label for="tarif_jenis_pembayaran" class="mb-2">{{ __('epembayaranTarifPerAngkatan.table.jenisPembayaran') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="tarif_jenis_pembayaran" x-model="form.jenis_pembayaran"
                placeholder="{{ __('epembayaranTarifPerAngkatan.form.jenisPembayaranPlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.jenis_pembayaran ? 'true' : null" />
            <p class="{{ $fieldError }}" x-show="formErrors.jenis_pembayaran" x-cloak x-text="formErrors.jenis_pembayaran"></p>
        </div>

        <div>
            <x-ui.label for="tarif_gelombang" class="mb-2">{{ __('epembayaranTarifPerAngkatan.table.gelombang') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="tarif_gelombang" x-model="form.gelombang"
                placeholder="{{ __('epembayaranTarifPerAngkatan.form.gelombangPlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.gelombang ? 'true' : null" />
            <p class="{{ $fieldError }}" x-show="formErrors.gelombang" x-cloak x-text="formErrors.gelombang"></p>
        </div>

        <div>
            <x-ui.label for="tarif_jalur_masuk" class="mb-2">{{ __('epembayaranTarifPerAngkatan.table.jalurMasuk') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="tarif_jalur_masuk" x-model="form.jalur_masuk"
                placeholder="{{ __('epembayaranTarifPerAngkatan.form.jalurMasukPlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.jalur_masuk ? 'true' : null" />
            <p class="{{ $fieldError }}" x-show="formErrors.jalur_masuk" x-cloak x-text="formErrors.jalur_masuk"></p>
        </div>
</x-main.epembayaran.tarif-per-angkatan.form-section>

{{-- Program & Jadwal --}}
<x-main.epembayaran.tarif-per-angkatan.form-section :title="__('epembayaranTarifPerAngkatan.form.programSection')">
        <div>
            <x-ui.label for="tarif_program_studi" class="mb-2">{{ __('epembayaranTarifPerAngkatan.table.programStudi') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="tarif_program_studi" x-model="form.program_studi"
                placeholder="{{ __('epembayaranTarifPerAngkatan.form.programStudiPlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.program_studi ? 'true' : null" />
            <p class="{{ $fieldError }}" x-show="formErrors.program_studi" x-cloak x-text="formErrors.program_studi"></p>
        </div>

        <div>
            <x-ui.label for="tarif_waktu_kuliah" class="mb-2">{{ __('epembayaranTarifPerAngkatan.table.waktuKuliah') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.combobox :defaultValue="old('waktu_kuliah', $tarifPerAngkatan?->waktu_kuliah ?? 'Pagi')" @change="form.waktu_kuliah = $event.detail.value">
                <x-ui.combobox.input id="tarif_waktu_kuliah" placeholder="{{ __('epembayaranTarifPerAngkatan.form.waktuKuliahPlaceholder') }}" show-trigger
                    x-bind:aria-invalid="formErrors.waktu_kuliah ? 'true' : null" />
                <x-ui.combobox.content>
                    @foreach (\App\Models\TarifPerAngkatan::WAKTU_KULIAH as $waktu)
                        <x-ui.combobox.item value="{{ $waktu }}">{{ $waktu }}</x-ui.combobox.item>
                    @endforeach
                </x-ui.combobox.content>
            </x-ui.combobox>
            <p class="{{ $fieldError }}" x-show="formErrors.waktu_kuliah" x-cloak x-text="formErrors.waktu_kuliah"></p>
        </div>

        <div>
            <x-ui.label for="tarif_pembayaran_awal" class="mb-2">{{ __('epembayaranTarifPerAngkatan.table.pembayaranAwal') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="tarif_pembayaran_awal" type="date" x-model="form.pembayaran_awal"
                x-bind:aria-invalid="formErrors.pembayaran_awal ? 'true' : null" />
            <p class="{{ $fieldError }}" x-show="formErrors.pembayaran_awal" x-cloak x-text="formErrors.pembayaran_awal"></p>
        </div>

        <div>
            <x-ui.label for="tarif_pembayaran_akhir" class="mb-2">{{ __('epembayaranTarifPerAngkatan.table.pembayaranAkhir') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="tarif_pembayaran_akhir" type="date" x-model="form.pembayaran_akhir"
                x-bind:aria-invalid="formErrors.pembayaran_akhir ? 'true' : null" />
            <p class="{{ $fieldError }}" x-show="formErrors.pembayaran_akhir" x-cloak x-text="formErrors.pembayaran_akhir"></p>
        </div>
</x-main.epembayaran.tarif-per-angkatan.form-section>

{{-- Tarif & Cicilan --}}
<x-main.epembayaran.tarif-per-angkatan.form-section :title="__('epembayaranTarifPerAngkatan.form.tarifSection')">
        <div>
            <x-ui.label for="tarif_tarif" class="mb-2">{{ __('epembayaranTarifPerAngkatan.table.tarif') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="tarif_tarif" type="number" min="0" step="1" inputmode="numeric"
                x-model="form.tarif"
                placeholder="{{ __('epembayaranTarifPerAngkatan.form.tarifPlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.tarif ? 'true' : null" />
            <p class="{{ $fieldError }}" x-show="formErrors.tarif" x-cloak x-text="formErrors.tarif"></p>
        </div>

        <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 px-4 py-3 dark:border-gray-700">
            <div>
                <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ __('epembayaranTarifPerAngkatan.table.skemaCicilan') }}</p>
                <p class="mt-0.5 text-xs text-gray-400 dark:text-gray-500">{{ __('epembayaranTarifPerAngkatan.form.skemaCicilanHint') }}</p>
            </div>
            <x-ui.switch model="form.skema_cicilan" size="sm" aria-label="{{ __('epembayaranTarifPerAngkatan.table.skemaCicilan') }}" />
        </div>
</x-main.epembayaran.tarif-per-angkatan.form-section>
