{{--
    Section header bersama form & detail Tarif per Angkatan: judul section dengan pemisah
    dashed + grid field maksimal 3 kolom per baris (standar form/detail,
    design-rules.md §4 — `sm:grid-cols-2 lg:grid-cols-3`).
    Props: title, cols.
--}}
@props(['title', 'cols' => 'sm:grid-cols-2 lg:grid-cols-3'])

<section>
    <h3 class="border-b border-dashed border-gray-200 pb-2 text-sm font-semibold text-gray-700 dark:border-gray-700 dark:text-gray-300">{{ $title }}</h3>

    <div class="mt-4 grid gap-4 {{ $cols }}">
        {{ $slot }}
    </div>
</section>
