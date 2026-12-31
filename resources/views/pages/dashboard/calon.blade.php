@extends('layouts.app')

@section('content')
    {{-- Calon mahasiswa dashboard — customizable like every dashboard (design-rules.md §4). --}}
    <div x-data="{
            customize: false,
            showInfo: true,
            biodataOpen: {{ ($showBiodataModal ?? false) || $errors->any() ? 'true' : 'false' }},
            showReminder: {{ session('biodataSkipped') ? 'true' : 'false' }},
            dragId: null,
            handleId: null,
            widgets: {},
            titles: {},
            storageKey: 'ecampuz-dashboard-calon-layout-v1',
            defaults: { 'biodata-banner': 4, 'welcome': 3, 'billing': 1, 'tracks': 4, 'flow': 4 },
            hiddenWidgets() { return Object.keys(this.widgets).filter((id) => this.widgets[id]?.hidden); },
            init() {
                document.querySelectorAll('.dashboard-widget').forEach((el) => { this.titles[el.dataset.widgetId] = el.dataset.title; });
                let saved = {};
                try { saved = JSON.parse(localStorage.getItem(this.storageKey) || '{}'); } catch (e) { saved = {}; }
                Object.keys(this.defaults).forEach((id) => {
                    this.widgets[id] = {
                        span: saved.spans?.[id] ?? this.defaults[id],
                        hidden: Array.isArray(saved.hidden) ? saved.hidden.includes(id) : false,
                    };
                });
                const grid = this.$refs.grid;
                const order = Array.isArray(saved.order) && saved.order.length ? saved.order : Object.keys(this.defaults);
                order.forEach((id) => { const el = grid.querySelector(`[data-widget-id='${id}']`); if (el) grid.appendChild(el); });
            },
            save() {
                const order = [...this.$refs.grid.querySelectorAll('.dashboard-widget')].map((el) => el.dataset.widgetId);
                const spans = {};
                const hidden = [];
                Object.entries(this.widgets).forEach(([id, w]) => { spans[id] = w.span; if (w.hidden) hidden.push(id); });
                try { localStorage.setItem(this.storageKey, JSON.stringify({ order, spans, hidden })); } catch (e) {}
            },
            refreshCharts() { setTimeout(() => window.dispatchEvent(new Event('resize')), 60); },
            setSpan(id, span) { this.widgets[id].span = span; this.save(); this.refreshCharts(); },
            hide(id) { this.widgets[id].hidden = true; this.save(); },
            show(id) { this.widgets[id].hidden = false; this.save(); this.refreshCharts(); },
            resetLayout() { try { localStorage.removeItem(this.storageKey); } catch (e) {} location.reload(); },
            dragStart(e, id) { this.dragId = id; e.dataTransfer.effectAllowed = 'move'; try { e.dataTransfer.setData('text/plain', id); } catch (err) {} },
            dragEnd() { this.dragId = null; this.handleId = null; this.save(); this.refreshCharts(); },
            dragOver(e) {
                if (!this.dragId) return;
                e.preventDefault();
                const grid = this.$refs.grid;
                const dragged = grid.querySelector(`[data-widget-id='${this.dragId}']`);
                const hit = document.elementFromPoint(e.clientX, e.clientY);
                const target = hit ? hit.closest('.dashboard-widget') : null;
                if (!target || target === dragged) return;
                const r = target.getBoundingClientRect();
                const sameRow = e.clientY >= r.top && e.clientY <= r.bottom;
                const after = sameRow ? e.clientX > r.left + r.width / 2 : e.clientY > r.top + r.height / 2;
                grid.insertBefore(dragged, after ? target.nextSibling : target);
            },
        }" class="space-y-5">

        @if (session('success'))
            <div x-data="{ showToast: true }" x-init="setTimeout(() => showToast = false, 6000)" x-show="showToast" x-cloak x-transition.opacity
                class="fixed top-4 left-1/2 z-[80] w-[calc(100%-2rem)] max-w-md -translate-x-1/2">
                <div class="flex items-center gap-2.5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 shadow-theme-md dark:border-green-500/30 dark:bg-green-500/10">
                    <x-svg.check-circle class="size-5 shrink-0 text-green-600 dark:text-green-400" />
                    <p class="flex-1 text-sm font-medium text-green-800 dark:text-green-300">{{ session('success') }}</p>
                    <button type="button" @click="showToast = false" aria-label="Close" class="text-green-500 transition-colors hover:text-green-700 dark:text-green-400 dark:hover:text-green-300">
                        <x-svg.x class="size-4" />
                    </button>
                </div>
            </div>
        @endif

        <x-main.dashboard.admisi.page-header />

        {{-- Customize mode info --}}
        <div x-show="customize && showInfo" x-cloak x-transition class="relative rounded-xl border border-blue-light-200 bg-blue-light-50 px-4 py-3.5 pe-10 sm:px-5 dark:border-blue-light-500/30 dark:bg-blue-light-500/10">
            <div class="flex gap-2.5">
                <x-svg.info-circle class="mt-0.5 size-4.5 shrink-0 text-blue-light-600 dark:text-blue-light-400" />
                <div>
                    <p class="text-sm font-semibold text-blue-light-900 dark:text-blue-light-200">{{ __('dashboard.customize.title') }}</p>
                    <p class="mt-0.5 text-sm text-blue-light-800/90 dark:text-blue-light-300">{{ __('dashboard.customize.help') }}</p>
                </div>
            </div>
            <button type="button" @click="showInfo = false" aria-label="Close" class="absolute top-3 end-3 text-blue-light-500 transition-colors hover:text-blue-light-700 dark:text-blue-light-400 dark:hover:text-blue-light-200">
                <x-svg.x class="size-4" />
            </button>
        </div>

        {{-- Hidden cards --}}
        <div x-show="customize" x-cloak class="flex flex-wrap items-center gap-x-3 gap-y-2 rounded-2xl border border-gray-200 bg-white px-5 py-3.5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <span class="text-sm font-medium text-gray-800 dark:text-white/90">{{ __('dashboard.customize.hiddenTitle') }}</span>
            <span x-show="hiddenWidgets().length === 0" class="inline-flex items-center gap-1.5 text-sm text-gray-400 dark:text-gray-500">
                <x-svg.info-circle class="size-4 shrink-0" />
                {{ __('dashboard.customize.noHidden') }}
            </span>
            <template x-for="id in hiddenWidgets()" :key="id">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 py-1 pe-1 ps-3 text-xs font-medium text-gray-700 dark:bg-white/5 dark:text-gray-300">
                    <span x-text="titles[id]"></span>
                    <button type="button" @click="show(id)" :title="'{{ __('dashboard.customize.restore') }}'" class="flex size-5 items-center justify-center rounded-full bg-white text-gray-600 shadow-theme-xs transition-colors hover:text-brand-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:text-brand-400">
                        <x-svg.eye class="size-3.5" />
                    </button>
                </span>
            </template>
        </div>

        {{-- Widget grid --}}
        <div x-ref="grid" data-tour-step
            data-tour-title="{{ __('tour.dashboard.gridTitle') }}"
            data-tour-desc="{{ __('tour.dashboard.gridDesc') }}"
            @dragover="dragOver($event)" class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @unless ($biodata?->completed_at)
                <x-main.dashboard.admisi.widget-shell id="biodata-banner" default-span="4" title="{{ __('calon.biodataBannerTitle') }}">
                    <x-main.dashboard.calon.biodata-banner />
                </x-main.dashboard.admisi.widget-shell>
            @endunless

            <x-main.dashboard.admisi.widget-shell id="welcome" default-span="3" title="{{ __('calon.welcomeTitle', ['name' => \Illuminate\Support\Str::before(auth()->user()->name, ' ')]) }}">
                <x-main.dashboard.calon.welcome-card :name="\Illuminate\Support\Str::before(auth()->user()->name, ' ')" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="billing" default-span="1" title="{{ __('calon.billing') }}">
                <x-main.dashboard.calon.billing-card />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="tracks" default-span="4" title="{{ __('calon.tracksTitle') }}">
                <x-main.dashboard.calon.tracks-card />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="flow" default-span="4" title="{{ __('calon.flowTitle') }}">
                <x-main.dashboard.calon.flow-card />
            </x-main.dashboard.admisi.widget-shell>
        </div>

        {{-- Biodata reminder popover (after "Lewati") --}}
        <div x-show="showReminder" x-cloak class="fixed inset-0 z-[65]" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-gray-900/40" @click="showReminder = false"></div>
            <div class="pointer-events-none absolute inset-x-0 top-[18%] flex justify-center px-4">
                <div x-show="showReminder" x-transition.opacity.scale.origin-top class="pointer-events-auto relative w-full max-w-sm rounded-xl bg-white p-4 shadow-2xl dark:bg-gray-800">
                    <span class="absolute -top-1.5 left-1/2 size-3 -translate-x-1/2 rotate-45 bg-white dark:bg-gray-800" aria-hidden="true"></span>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('biodata.reminderTitle') }}</p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ __('biodata.reminderText') }}</p>
                    <div class="mt-3 flex justify-end">
                        <x-ui.button size="sm" class="rounded-lg bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-200" @click="showReminder = false">
                            {{ __('biodata.ok') }}
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>

        <x-main.dashboard.calon.biodata-modal :biodata="$biodata" />
    </div>
@endsection
