{{--
    Tombol "Butuh Bantuan?" — standar untuk semua role & halaman publik.
    Mengarah ke WhatsApp support (0811-2534-835). Dipakai sebagai item menu
    di dropdown profil (setelah Ubah Peran) dan pojok kanan atas halaman login.
    Prop `variant`: pill (default) | icon (hanya ikon headset).
--}}
@props(['variant' => 'pill'])

<a href="https://wa.me/628112534835" target="_blank" rel="noopener noreferrer"
    aria-label="{{ __('apps.needHelp') }}" title="{{ __('apps.needHelp') }}"
    @if ($variant === 'icon')
        class="inline-flex size-9 items-center justify-center rounded-lg text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-200"
    @else
        class="inline-flex items-center gap-2 rounded-full border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-800 transition-colors hover:border-gray-400 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90 dark:hover:border-gray-600 dark:hover:bg-white/5"
    @endif>
    <x-svg.headset class="size-4" />
    @if ($variant !== 'icon')
        <span>{{ __('apps.needHelp') }}</span>
    @endif
</a>
