{{--
    Field form Program Studi — dipakai halaman create & edit (new page, lihat
    Form Complexity-Based Pattern di design-rules.md §4). State form Alpine
    (`form`, `formErrors`) dimiliki halaman; komponen ini murni Blade + x-model.
    Prop `programStudi` = null (create) atau model (edit, untuk nilai awal).
--}}
@props(['programStudi' => null])

@php
    $selectClass = 'h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs transition-colors outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 focus-visible:border-brand-300 focus-visible:ring-3 focus-visible:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40 dark:focus-visible:border-brand-500/40';
    $fieldError = 'mt-1.5 text-xs text-error-500';
    $fieldHint = 'mt-1.5 text-xs text-gray-400 dark:text-gray-500';
    $radioClass = 'size-4 shrink-0 accent-brand-500';
@endphp

{{-- Kode & Label --}}
<x-main.eadmisi.program-studi.form-section :title="__('programStudi.form.codeSection')">
        <div>
            <x-ui.label for="program_studi_kode" class="mb-2">{{ __('programStudi.form.code') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="program_studi_kode" x-ref="kodeInput" x-model="form.kode"
                placeholder="{{ __('programStudi.form.codePlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.kode ? 'true' : null" />
            <p class="{{ $fieldHint }}">{{ __('programStudi.form.codeHint') }}</p>
            <p class="{{ $fieldError }}" x-show="formErrors.kode" x-cloak x-text="formErrors.kode"></p>
        </div>

        <div>
            <x-ui.label for="program_studi_label_nim" class="mb-2">{{ __('programStudi.form.labelNim') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="program_studi_label_nim" x-model="form.label_nim"
                placeholder="{{ __('programStudi.form.labelNimPlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.label_nim ? 'true' : null" />
            <p class="{{ $fieldHint }}">{{ __('programStudi.form.labelNimHint') }}</p>
            <p class="{{ $fieldError }}" x-show="formErrors.label_nim" x-cloak x-text="formErrors.label_nim"></p>
        </div>

        <div>
            <x-ui.label for="program_studi_label_no_pendaftaran" class="mb-2">{{ __('programStudi.form.labelRegNo') }}</x-ui.label>
            <x-ui.input id="program_studi_label_no_pendaftaran" x-model="form.label_no_pendaftaran"
                placeholder="{{ __('programStudi.form.labelRegNoPlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.label_no_pendaftaran ? 'true' : null" />
            <p class="{{ $fieldHint }}">{{ __('programStudi.form.labelRegNoHint') }}</p>
            <p class="{{ $fieldError }}" x-show="formErrors.label_no_pendaftaran" x-cloak x-text="formErrors.label_no_pendaftaran"></p>
        </div>
</x-main.eadmisi.program-studi.form-section>

{{-- Identitas Program Studi --}}
<x-main.eadmisi.program-studi.form-section :title="__('programStudi.form.identitySection')">
        <div>
            <x-ui.label for="program_studi_nama" class="mb-2">{{ __('programStudi.form.name') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="program_studi_nama" x-model="form.nama"
                placeholder="{{ __('programStudi.form.namePlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.nama ? 'true' : null" />
            <p class="{{ $fieldError }}" x-show="formErrors.nama" x-cloak x-text="formErrors.nama"></p>
        </div>

        <div>
            <x-ui.label for="program_studi_jurusan" class="mb-2">{{ __('programStudi.form.jurusan') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.input id="program_studi_jurusan" x-model="form.jurusan"
                placeholder="{{ __('programStudi.form.jurusanPlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.jurusan ? 'true' : null" />
            <p class="{{ $fieldError }}" x-show="formErrors.jurusan" x-cloak x-text="formErrors.jurusan"></p>
        </div>

        <div>
            <x-ui.label for="program_studi_jenjang" class="mb-2">{{ __('programStudi.form.level') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.combobox :defaultValue="old('jenjang', $programStudi?->jenjang)" @change="form.jenjang = $event.detail.value">
                <x-ui.combobox.input id="program_studi_jenjang" placeholder="{{ __('programStudi.form.levelPlaceholder') }}" show-trigger
                    x-bind:aria-invalid="formErrors.jenjang ? 'true' : null" />
                <x-ui.combobox.content class="print:hidden">
                    @foreach (\App\Models\ProgramStudi::JENJANGS as $jenjang)
                        <x-ui.combobox.item value="{{ $jenjang }}">{{ $jenjang }}</x-ui.combobox.item>
                    @endforeach
                </x-ui.combobox.content>
            </x-ui.combobox>
            <p class="{{ $fieldError }}" x-show="formErrors.jenjang" x-cloak x-text="formErrors.jenjang"></p>
        </div>
</x-main.eadmisi.program-studi.form-section>

{{-- Status & Pengaturan --}}
<x-main.eadmisi.program-studi.form-section :title="__('programStudi.form.settingsSection')">
        <div>
            <x-ui.label for="program_studi_program" class="mb-2">{{ __('programStudi.form.program') }} <span class="text-error-500">*</span></x-ui.label>
            <x-ui.combobox :defaultValue="old('program', $programStudi?->program)" @change="form.program = $event.detail.value">
                <x-ui.combobox.input id="program_studi_program" placeholder="{{ __('programStudi.form.programPlaceholder') }}" show-trigger
                    x-bind:aria-invalid="formErrors.program ? 'true' : null" />
                <x-ui.combobox.content class="print:hidden">
                    @foreach (\App\Models\ProgramStudi::PROGRAMS as $program)
                        <x-ui.combobox.item value="{{ $program }}">{{ $program }}</x-ui.combobox.item>
                    @endforeach
                </x-ui.combobox.content>
            </x-ui.combobox>
            <p class="{{ $fieldError }}" x-show="formErrors.program" x-cloak x-text="formErrors.program"></p>
        </div>

        <div>
            <x-ui.label class="mb-2">{{ __('programStudi.form.kelompok') }} <span class="text-error-500">*</span></x-ui.label>
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-2">
                @foreach (\App\Models\ProgramStudi::KELOMPOKS as $kelompok)
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-700 select-none dark:text-gray-300">
                        <input type="radio" value="{{ $kelompok }}" x-model="form.kelompok" class="{{ $radioClass }}">
                        {{ $kelompok }}
                    </label>
                @endforeach
            </div>
            <p class="{{ $fieldError }}" x-show="formErrors.kelompok" x-cloak x-text="formErrors.kelompok"></p>
        </div>

        <div>
            <x-ui.label for="program_studi_passing_grade" class="mb-2">{{ __('programStudi.form.passingGrade') }}</x-ui.label>
            <x-ui.input id="program_studi_passing_grade" type="number" min="0" max="100" step="1" inputmode="numeric"
                x-model="form.passing_grade"
                placeholder="{{ __('programStudi.form.passingGradePlaceholder') }}" autocomplete="off"
                x-bind:aria-invalid="formErrors.passing_grade ? 'true' : null" />
            <p class="{{ $fieldHint }}">{{ __('programStudi.form.passingGradeHint') }}</p>
            <p class="{{ $fieldError }}" x-show="formErrors.passing_grade" x-cloak x-text="formErrors.passing_grade"></p>
        </div>

        <div>
            <x-ui.label class="mb-2">{{ __('programStudi.form.isActive') }} <span class="text-error-500">*</span></x-ui.label>
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-2">
                <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-700 select-none dark:text-gray-300">
                    <input type="radio" x-model="form.is_active" :value="true" class="{{ $radioClass }}">
                    {{ __('programStudi.form.active') }}
                </label>
                <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-700 select-none dark:text-gray-300">
                    <input type="radio" x-model="form.is_active" :value="false" class="{{ $radioClass }}">
                    {{ __('programStudi.form.inactive') }}
                </label>
            </div>
            <p class="{{ $fieldError }}" x-show="formErrors.is_active" x-cloak x-text="formErrors.is_active"></p>
        </div>
    </div>
</x-main.eadmisi.program-studi.form-section>
