@props([
    'name',
])
<div class="relative h-full overflow-hidden rounded-2xl bg-linear-to-br from-brand-100 via-brand-50 to-white px-6 py-6 shadow-theme-xs sm:px-8 dark:from-brand-500/20 dark:via-brand-500/10 dark:to-gray-800 dark:ring-1 dark:ring-gray-800">
    {{-- Decorative illustration (abstract) --}}
    <svg class="pointer-events-none absolute -end-4 top-1/2 hidden size-44 -translate-y-1/2 rotate-6 text-brand-300/60 sm:block dark:text-brand-500/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z" /><path d="M22 10v6" /><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5" /></svg>
    <span class="pointer-events-none absolute end-32 top-4 size-10 rounded-full bg-brand-200/70 dark:bg-brand-500/20" aria-hidden="true"></span>
    <span class="pointer-events-none absolute end-10 bottom-3 size-16 rounded-full bg-brand-100/80 dark:bg-brand-500/10" aria-hidden="true"></span>

    <div class="relative max-w-md">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ __('calon.welcomeTitle', ['name' => $name]) }}</h2>
        <p class="mt-2 text-sm leading-relaxed text-gray-700 dark:text-gray-300">{{ __('calon.welcomeText') }}</p>
    </div>
</div>
