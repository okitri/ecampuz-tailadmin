@php
    $selectClass = 'h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs transition-colors outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 focus-visible:border-brand-300 focus-visible:ring-3 focus-visible:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40 dark:focus-visible:border-brand-500/40';
    $fieldError = 'mt-1.5 text-xs text-error-500';
    $fieldHint = 'mt-1.5 text-xs text-gray-400 dark:text-gray-500';
    $sectionTitle = 'border-b border-dashed border-gray-200 pb-2 text-sm font-semibold text-gray-700 dark:border-gray-700 dark:text-gray-300';
    $radioClass = 'size-4 shrink-0 accent-brand-500';
@endphp

<div x-show="showForm" x-cloak class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true"
    @keydown.escape.window="closeForm()">
    <div class="fixed inset-0 bg-gray-900/50" @click="closeForm()"></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div x-show="showForm" x-transition.opacity.scale.origin-center @click.stop
            class="w-full max-w-3xl rounded-2xl bg-white p-6 shadow-theme-lg dark:border dark:border-gray-800 dark:bg-gray-800">
            <div class="flex items-start justify-between gap-3">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white/90">
                    <span x-show="!editing">{{ __('programStudi.form.createTitle') }}</span>
                    <span x-show="editing" style="display: none;">{{ __('programStudi.form.editTitle') }}</span>
                </h2>
                <x-ui.button variant="ghost" size="icon-xs" class="text-gray-400 hover:text-gray-600 dark:text-gray-400 dark:hover:text-white" @click="closeForm()" aria-label="{{ __('programStudi.form.close') }}">
                    <x-svg.x class="size-4.5" />
                </x-ui.button>
            </div>

            <form class="mt-5 space-y-7" @submit.prevent="submitForm()" novalidate>
                <div x-show="formError" x-cloak class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 dark:border-red-500/30 dark:bg-red-500/10">
                    <p class="text-sm text-red-600 dark:text-red-300" x-text="formError"></p>
                </div>

                {{-- Kode & Label --}}
                <section>
                    <h3 class="{{ $sectionTitle }}">{{ __('programStudi.form.codeSection') }}</h3>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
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
                    </div>
                </section>

                {{-- Identitas Program Studi --}}
                <section>
                    <h3 class="{{ $sectionTitle }}">{{ __('programStudi.form.identitySection') }}</h3>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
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
                            <select id="program_studi_jenjang" x-model="form.jenjang" class="{{ $selectClass }}"
                                x-bind:aria-invalid="formErrors.jenjang ? 'true' : null">
                                <option value="">{{ __('programStudi.form.levelPlaceholder') }}</option>
                                @foreach (\App\Models\ProgramStudi::JENJANGS as $jenjang)
                                    <option value="{{ $jenjang }}">{{ $jenjang }}</option>
                                @endforeach
                            </select>
                            <p class="{{ $fieldError }}" x-show="formErrors.jenjang" x-cloak x-text="formErrors.jenjang"></p>
                        </div>
                    </div>
                </section>

                {{-- Status & Pengaturan --}}
                <section>
                    <h3 class="{{ $sectionTitle }}">{{ __('programStudi.form.settingsSection') }}</h3>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <div>
                            <x-ui.label for="program_studi_program" class="mb-2">{{ __('programStudi.form.program') }} <span class="text-error-500">*</span></x-ui.label>
                            <select id="program_studi_program" x-model="form.program" class="{{ $selectClass }}"
                                x-bind:aria-invalid="formErrors.program ? 'true' : null">
                                <option value="">{{ __('programStudi.form.programPlaceholder') }}</option>
                                @foreach (\App\Models\ProgramStudi::PROGRAMS as $program)
                                    <option value="{{ $program }}">{{ $program }}</option>
                                @endforeach
                            </select>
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
                </section>

                <div class="flex items-center justify-end gap-2.5 border-t border-gray-100 pt-5 dark:border-gray-800">
                    <x-ui.button type="button" variant="outline" size="sm" class="rounded-lg" @click="closeForm()" x-bind:disabled="formSaving">
                        {{ __('programStudi.form.cancel') }}
                    </x-ui.button>
                    <x-ui.button type="submit" size="sm" class="rounded-lg px-4" x-bind:disabled="formSaving">
                        <span x-show="!formSaving">{{ __('programStudi.form.save') }}</span>
                        <span x-show="formSaving" style="display: none;">{{ __('programStudi.form.saving') }}</span>
                    </x-ui.button>
                </div>
            </form>
        </div>
    </div>
</div>
