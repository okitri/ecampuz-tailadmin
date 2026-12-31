@php
    $selectClass = 'h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs transition-colors outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 focus-visible:border-brand-300 focus-visible:ring-3 focus-visible:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40 dark:focus-visible:border-brand-500/40';
    $fieldError = 'mt-1.5 text-xs text-error-500';
@endphp

<div x-show="showForm" x-cloak class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true"
    @keydown.escape.window="closeForm()">
    <div class="fixed inset-0 bg-gray-900/50" @click="closeForm()"></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div x-show="showForm" x-transition.opacity.scale.origin-center @click.stop
            class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:border dark:border-gray-800 dark:bg-gray-800">
            <div class="flex items-start justify-between gap-3">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white/90">
                    <span x-show="!editing">{{ __('periode.form.createTitle') }}</span>
                    <span x-show="editing" style="display: none;">{{ __('periode.form.editTitle') }}</span>
                </h2>
                <x-ui.button variant="ghost" size="icon-xs" class="text-gray-400 hover:text-gray-600 dark:text-gray-400 dark:hover:text-white" @click="closeForm()" aria-label="{{ __('periode.form.close') }}">
                    <x-svg.x class="size-4.5" />
                </x-ui.button>
            </div>

            <form class="mt-5 space-y-4" @submit.prevent="submitForm()" novalidate>
                <div x-show="formError" x-cloak class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 dark:border-red-500/30 dark:bg-red-500/10">
                    <p class="text-sm text-red-600 dark:text-red-300" x-text="formError"></p>
                </div>

                <div>
                    <x-ui.label for="periode_tahun_akademik" class="mb-2">{{ __('periode.form.academicYear') }} <span class="text-error-500">*</span></x-ui.label>
                    <x-ui.input id="periode_tahun_akademik" x-ref="tahunInput" x-model="form.tahun_akademik"
                        placeholder="{{ __('periode.form.academicYearPlaceholder') }}" inputmode="numeric" autocomplete="off"
                        x-bind:aria-invalid="formErrors.tahun_akademik ? 'true' : null" />
                    <p class="mt-1.5 text-xs text-gray-400 dark:text-gray-500">{{ __('periode.form.academicYearHint') }}</p>
                    <p class="{{ $fieldError }}" x-show="formErrors.tahun_akademik" x-cloak x-text="formErrors.tahun_akademik"></p>
                </div>

                <div>
                    <x-ui.label for="periode_semester" class="mb-2">{{ __('periode.form.semester') }} <span class="text-error-500">*</span></x-ui.label>
                    <x-ui.combobox :defaultValue="'Ganjil'" @change="form.semester = $event.detail.value">
                        <x-ui.combobox.input id="periode_semester" placeholder="{{ __('periode.form.semesterPlaceholder') }}" show-trigger
                            x-bind:aria-invalid="formErrors.semester ? 'true' : null" />
                        <x-ui.combobox.content>
                            <x-ui.combobox.item value="Ganjil">{{ __('periode.semester.ganjil') }}</x-ui.combobox.item>
                            <x-ui.combobox.item value="Genap">{{ __('periode.semester.genap') }}</x-ui.combobox.item>
                        </x-ui.combobox.content>
                    </x-ui.combobox>
                    <p class="{{ $fieldError }}" x-show="formErrors.semester" x-cloak x-text="formErrors.semester"></p>
                </div>

                <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 px-4 py-3 dark:border-gray-700">
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ __('periode.form.isActive') }}</p>
                        <p class="mt-0.5 text-xs text-gray-400 dark:text-gray-500">{{ __('periode.form.isActiveHint') }}</p>
                    </div>
                    <x-ui.switch model="form.is_active" size="sm" aria-label="{{ __('periode.form.isActive') }}" />
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-1">
                    <x-ui.button type="button" variant="outline" size="sm" class="rounded-lg" @click="closeForm()" x-bind:disabled="formSaving">
                        {{ __('periode.form.cancel') }}
                    </x-ui.button>
                    <x-ui.button type="submit" size="sm" class="rounded-lg px-4" x-bind:disabled="formSaving">
                        <span x-show="!formSaving">{{ __('periode.form.save') }}</span>
                        <span x-show="formSaving" style="display: none;">{{ __('periode.form.saving') }}</span>
                    </x-ui.button>
                </div>
            </form>
        </div>
    </div>
</div>
