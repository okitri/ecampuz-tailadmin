@php
    $rows = [
        ['name' => 'Muhammad Arga', 'track' => __('dashboard.track.achievement'), 'status' => __('dashboard.status.registeredFree'), 'badge' => 'success', 'date' => '08 Des 2026, 04:02'],
        ['name' => 'Dustin Onoha', 'track' => __('dashboard.track.independent'), 'status' => __('dashboard.status.waitingPayment'), 'badge' => 'warning', 'date' => '07 Des 2026, 10:12'],
        ['name' => 'Oki T Wibowo', 'track' => __('dashboard.track.achievement'), 'status' => __('dashboard.status.examDone'), 'badge' => 'info', 'date' => '07 Des 2026, 07:12'],
        ['name' => 'Helga Andini', 'track' => __('dashboard.track.snbp'), 'status' => __('dashboard.status.accepted'), 'badge' => 'success', 'date' => '06 Des 2026, 11:25'],
        ['name' => 'Stefany Putri Sudibyo', 'track' => __('dashboard.track.transfer'), 'status' => __('dashboard.status.accepted'), 'badge' => 'success', 'date' => '04 Des 2026, 13:18'],
    ];
    $sortIcon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 shrink-0 text-gray-400" aria-hidden="true"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>';
@endphp

<div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs sm:p-6 dark:border-gray-800 dark:bg-white/3">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('dashboard.latest.title') }}</h3>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ __('dashboard.latest.subtitle') }}</p>
        </div>
        <x-ui.button variant="outline" size="sm" as="a" href="#" class="gap-1.5 rounded-lg">
            {{ __('dashboard.seeAll') }}
            <x-svg.arrow-right class="size-4 rtl:rotate-180" />
        </x-ui.button>
    </div>

    <div class="mt-5 overflow-x-auto">
        <div class="min-w-[640px] overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-white/3">
                        <th class="px-4 py-3 text-start font-medium text-gray-700 dark:text-gray-300"><span class="inline-flex items-center gap-1.5">{{ __('dashboard.table.name') }} {!! $sortIcon !!}</span></th>
                        <th class="px-4 py-3 text-start font-medium text-gray-700 dark:text-gray-300"><span class="inline-flex items-center gap-1.5">{{ __('dashboard.table.track') }} {!! $sortIcon !!}</span></th>
                        <th class="px-4 py-3 text-start font-medium text-gray-700 dark:text-gray-300"><span class="inline-flex items-center gap-1.5">{{ __('dashboard.table.status') }} {!! $sortIcon !!}</span></th>
                        <th class="px-4 py-3 text-start font-medium text-gray-700 dark:text-gray-300"><span class="inline-flex items-center gap-1.5">{{ __('dashboard.table.date') }} {!! $sortIcon !!}</span></th>
                        <th class="px-4 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3.5 font-medium whitespace-nowrap text-gray-800 dark:text-white/90">{{ $row['name'] }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-gray-600 dark:text-gray-400">{{ $row['track'] }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <x-ui.badge variant="light" :color="$row['badge']" size="sm" class="rounded-full">{{ $row['status'] }}</x-ui.badge>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-gray-600 dark:text-gray-400">{{ $row['date'] }}</td>
                            <td class="px-4 py-3.5">
                                <div class="flex justify-end">
                                    <x-ui.button variant="outline" size="icon-xs" class="border-blue-light-200 text-blue-light-600 hover:bg-blue-light-50 hover:text-blue-light-700 dark:border-blue-light-500/30 dark:text-blue-light-400 dark:hover:bg-blue-light-500/10" aria-label="Detail {{ $row['name'] }}">
                                        <x-svg.eye class="size-4" />
                                    </x-ui.button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
