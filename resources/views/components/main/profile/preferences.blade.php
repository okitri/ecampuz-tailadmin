{{--
    Section Pengaturan Preferensi di halaman Pengaturan (/settings).
    Pilihan memakai combobox (standar select project) dan disimpan lewat
    Alpine.store('preferences') (localStorage), langsung berlaku di semua
    tabel list data (Periode & Program Studi):
    - rowActions: "all" = Tampil Semua (semua aksi ikon tampil, default)
                  | "menu" = Compact (detail + titik-tiga)
    - pagination: "paged" = Pagination Previous/Next (default)
                  | "infinite" = Infinite Scroll

    Catatan binding: input combobox TIDAK boleh di-x-model ke store —
    nilai store adalah kode ("all"/"menu"), sedangkan input menampilkan
    query teks label milik combobox sendiri. Cukup dengarkan event
    @change dari combobox lalu panggil setter store; defaultValue dibaca
    dari store agar label awal sesuai pilihan terakhir.
--}}
@php
    $sectionTitle = 'text-sm font-medium text-gray-800 dark:text-white/90';
    $sectionDesc = 'mt-0.5 text-sm text-gray-500 dark:text-gray-400';
@endphp

<x-ui.card class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-700 dark:bg-white/3">
    <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('profile.preferences.title') }}</h4>
    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('profile.preferences.subtitle') }}</p>

    <div class="mt-6 space-y-6">
        {{-- Baris: label kiri, combobox kanan --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0 max-w-md">
                <x-ui.label for="pref-row-actions" class="mb-1">{{ __('profile.preferences.rowActions.title') }}</x-ui.label>
                <p class="{{ $sectionDesc }}">{{ __('profile.preferences.rowActions.desc') }}</p>
            </div>
            <x-ui.combobox value-expr="$store.preferences.rowActions" @change="$store.preferences.setRowActions($event.detail.value)" class="w-full sm:w-64">
                <x-ui.combobox.input id="pref-row-actions" :placeholder="__('profile.preferences.rowActions.all')" show-trigger />
                <x-ui.combobox.content>
                    <x-ui.combobox.item value="all">{{ __('profile.preferences.rowActions.all') }}</x-ui.combobox.item>
                    <x-ui.combobox.item value="menu">{{ __('profile.preferences.rowActions.menu') }}</x-ui.combobox.item>
                </x-ui.combobox.content>
            </x-ui.combobox>
        </div>

        <div class="flex flex-wrap items-start justify-between gap-4 border-t border-gray-100 pt-6 dark:border-gray-800">
            <div class="min-w-0 max-w-md">
                <x-ui.label for="pref-pagination" class="mb-1">{{ __('profile.preferences.pagination.title') }}</x-ui.label>
                <p class="{{ $sectionDesc }}">{{ __('profile.preferences.pagination.desc') }}</p>
            </div>
            <x-ui.combobox value-expr="$store.preferences.pagination" @change="$store.preferences.setPagination($event.detail.value)" class="w-full sm:w-64">
                <x-ui.combobox.input id="pref-pagination" :placeholder="__('profile.preferences.pagination.paged')" show-trigger />
                <x-ui.combobox.content>
                    <x-ui.combobox.item value="paged">{{ __('profile.preferences.pagination.paged') }}</x-ui.combobox.item>
                    <x-ui.combobox.item value="infinite">{{ __('profile.preferences.pagination.infinite') }}</x-ui.combobox.item>
                </x-ui.combobox.content>
            </x-ui.combobox>
        </div>
    </div>
</x-ui.card>
