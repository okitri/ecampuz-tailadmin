{{--
    Biodata singkat popup — shown after first login until biodata is completed
    (see design-rules.md §4 "Dashboard per Role"). "Lewati" records
    skipped_at server-side; "Simpan" validates and marks completed_at.
    Controlled by the dashboard customizer Alpine state (biodataOpen).
--}}
@props([
    'biodata' => null,
])
@php
    $provinces = ['DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur', 'Banten', 'Sumatera Utara', 'Sulawesi Selatan'];
    $cities = ['Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Timur', 'Jakarta Barat', 'Jakarta Utara', 'Bandung', 'Bogor', 'Semarang', 'Surabaya', 'Yogyakarta', 'Medan', 'Makassar'];
    $selectClass = 'h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm font-normal text-gray-800 shadow-theme-xs transition-colors outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 focus-visible:border-brand-300 focus-visible:ring-3 focus-visible:ring-brand-500/20 disabled:bg-gray-100/50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-500/40';
    $sectionTitle = 'text-sm font-medium whitespace-nowrap text-gray-500 dark:text-gray-400';
    $divider = 'flex-1 border-t border-dashed border-gray-200 dark:border-gray-700';
    $fieldError = 'mt-1.5 text-xs text-error-500';
@endphp

<div x-show="biodataOpen" x-cloak class="fixed inset-0 z-[70] overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="biodata-title"
    @keydown.escape.window="biodataOpen = false">
    <div class="fixed inset-0 bg-gray-900/50" @click="biodataOpen = false"></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div x-show="biodataOpen" x-transition.opacity.scale.origin-center @click.stop
            class="w-full max-w-[640px] rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-800 sm:p-8">

            <h2 id="biodata-title" class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('biodata.title') }}</h2>

            <div class="mt-4 flex gap-2.5 rounded-xl border border-blue-light-200 bg-blue-light-50 px-4 py-3 dark:border-blue-light-500/30 dark:bg-blue-light-500/10">
                <x-svg.info-circle class="mt-0.5 size-4.5 shrink-0 text-blue-light-600 dark:text-blue-light-400" />
                <div>
                    <p class="text-sm font-semibold text-blue-light-900 dark:text-blue-light-200">{{ __('biodata.infoTitle') }}</p>
                    <p class="mt-0.5 text-sm text-blue-light-800/90 dark:text-blue-light-300">{{ __('biodata.infoText') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('calon.biodata.store') }}">
                @csrf

                <div class="mt-6 flex items-center gap-3">
                    <h3 class="{{ $sectionTitle }}">{{ __('biodata.sectionPersonal') }}</h3>
                    <span class="{{ $divider }}"></span>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-ui.label for="nama_lengkap" class="mb-2">{{ __('biodata.fullName') }} <span class="text-error-500">*</span></x-ui.label>
                        <x-ui.input id="nama_lengkap" name="nama_lengkap" required autocomplete="name"
                            value="{{ old('nama_lengkap', $biodata?->nama_lengkap ?? auth()->user()->name) }}" />
                        @error('nama_lengkap') <p class="{{ $fieldError }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <x-ui.label for="email" class="mb-2">{{ __('login.emailLabel') }} <span class="text-error-500">*</span></x-ui.label>
                        <x-ui.input id="email" type="email" disabled value="{{ auth()->user()->email }}" />
                    </div>

                    <div>
                        <x-ui.label class="mb-2.5">{{ __('biodata.gender') }} <span class="text-error-500">*</span></x-ui.label>
                        <div class="flex items-center gap-6 pt-1.5">
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-700 select-none dark:text-gray-300">
                                <input type="radio" name="jenis_kelamin" value="L" class="size-4 accent-brand-500"
                                    {{ old('jenis_kelamin', $biodata?->jenis_kelamin) === 'L' ? 'checked' : '' }} required>
                                {{ __('biodata.male') }}
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-700 select-none dark:text-gray-300">
                                <input type="radio" name="jenis_kelamin" value="P" class="size-4 accent-brand-500"
                                    {{ old('jenis_kelamin', $biodata?->jenis_kelamin) === 'P' ? 'checked' : '' }} required>
                                {{ __('biodata.female') }}
                            </label>
                        </div>
                        @error('jenis_kelamin') <p class="{{ $fieldError }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <x-ui.label for="no_hp" class="mb-2">{{ __('biodata.phone') }} <span class="text-error-500">*</span></x-ui.label>
                        <x-ui.input id="no_hp" name="no_hp" type="tel" inputmode="tel" required autocomplete="tel"
                            value="{{ old('no_hp', $biodata?->no_hp) }}" placeholder="{{ __('biodata.phonePlaceholder') }}" />
                        @error('no_hp') <p class="{{ $fieldError }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-7 flex items-center gap-3">
                    <h3 class="{{ $sectionTitle }}">{{ __('biodata.sectionDomicile') }}</h3>
                    <span class="{{ $divider }}"></span>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2" x-data="{ provinsi: @js(old('provinsi', $biodata?->provinsi)), kabupatenKota: @js(old('kabupaten_kota', $biodata?->kabupaten_kota)) }">
                    <div>
                        <x-ui.label for="provinsi" class="mb-2">{{ __('biodata.province') }} <span class="text-error-500">*</span></x-ui.label>
                        <x-ui.combobox :defaultValue="old('provinsi', $biodata?->provinsi)" @change="provinsi = $event.detail.value">
                            <x-ui.combobox.input id="provinsi" placeholder="{{ __('biodata.provincePlaceholder') }}" show-trigger required aria-required="true" />
                            <x-ui.combobox.content>
                                @foreach ($provinces as $province)
                                    <x-ui.combobox.item value="{{ $province }}">{{ $province }}</x-ui.combobox.item>
                                @endforeach
                            </x-ui.combobox.content>
                        </x-ui.combobox>
                        <input type="hidden" name="provinsi" x-model="provinsi" required>
                        @error('provinsi') <p class="{{ $fieldError }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <x-ui.label for="kabupaten_kota" class="mb-2">{{ __('biodata.city') }} <span class="text-error-500">*</span></x-ui.label>
                        <x-ui.combobox :defaultValue="old('kabupaten_kota', $biodata?->kabupaten_kota)" @change="kabupatenKota = $event.detail.value">
                            <x-ui.combobox.input id="kabupaten_kota" placeholder="{{ __('biodata.cityPlaceholder') }}" show-trigger required aria-required="true" />
                            <x-ui.combobox.content>
                                @foreach ($cities as $city)
                                    <x-ui.combobox.item value="{{ $city }}">{{ $city }}</x-ui.combobox.item>
                                @endforeach
                            </x-ui.combobox.content>
                        </x-ui.combobox>
                        <input type="hidden" name="kabupaten_kota" x-model="kabupatenKota" required>
                        @error('kabupaten_kota') <p class="{{ $fieldError }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-7 flex items-center justify-end gap-2.5">
                    <x-ui.button type="submit" formmethod="post" formaction="{{ route('calon.biodata.skip') }}" formnovalidate variant="outline" size="sm" class="rounded-lg">
                        {{ __('biodata.skip') }}
                    </x-ui.button>
                    <x-ui.button type="submit" size="sm" class="rounded-lg bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-200">
                        {{ __('biodata.save') }}
                    </x-ui.button>
                </div>
            </form>
        </div>
    </div>
</div>
