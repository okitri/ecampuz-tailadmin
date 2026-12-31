@extends('layouts.app')

@section('content')
    {{-- Dashboard customizer — standar untuk semua dashboard (lihat design-rules.md §4).
         State filter ePembayaran hidup di scope yang sama agar ikut pola customizer. --}}
    <div x-data="{
            customize: false,
            showInfo: true,
            dragId: null,
            handleId: null,
            widgets: {},
            titles: {},
            storageKey: 'ecampuz-epembayaran-dashboard-layout-v1',
            defaults: { 'stat-income': 1, 'stat-verified': 1, 'stat-arrears': 1, 'stat-today': 1, 'chart-daily': 2, 'chart-distribution': 2, 'table-latest': 4 },
            academicYearFilter: '2025/2026',
            semesterFilter: '{{ __('periode.semester.ganjil') }}',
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
                this.$nextTick(() => this.refreshCharts());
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

        <x-main.dashboard.epembayaran.page-header />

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

        <x-main.dashboard.epembayaran.dashboard-filters />

        {{-- Widget grid (4 columns on xl; spans applied per widget, see widget-shell) --}}
        <div x-ref="grid" data-tour-step
            data-tour-title="{{ __('tour.dashboard.gridTitle') }}"
            data-tour-desc="{{ __('tour.dashboard.gridDesc') }}"
            @dragover="dragOver($event)" class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-main.dashboard.admisi.widget-shell id="stat-income" default-span="1" title="{{ __('epembayaran.stats.income') }}">
                <x-main.dashboard.admisi.stat-card icon="banknote" color="brand"
                    label="{{ __('epembayaran.stats.income') }}"
                    value="Rp 1,24 M"
                    caption="{{ __('epembayaran.stats.incomeCaption') }}" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="stat-verified" default-span="1" title="{{ __('epembayaran.stats.verified') }}">
                <x-main.dashboard.admisi.stat-card icon="credit-card" color="success"
                    label="{{ __('epembayaran.stats.verified') }}"
                    value="318"
                    caption="{{ __('epembayaran.stats.verifiedCaption') }}" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="stat-arrears" default-span="1" title="{{ __('epembayaran.stats.arrears') }}">
                <x-main.dashboard.admisi.stat-card icon="receipt" color="error"
                    label="{{ __('epembayaran.stats.arrears') }}"
                    value="42"
                    caption="{{ __('epembayaran.stats.arrearsCaption') }}" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="stat-today" default-span="1" title="{{ __('epembayaran.stats.todayIncome') }}">
                <x-main.dashboard.admisi.stat-card icon="clipboard-check" color="info"
                    label="{{ __('epembayaran.stats.todayIncome') }}"
                    value="Rp 22,4 jt"
                    caption="{{ __('epembayaran.stats.todayIncomeCaption') }}" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="chart-daily" default-span="2" title="{{ __('epembayaran.daily.title') }}">
                <x-main.dashboard.epembayaran.daily-chart />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="chart-distribution" default-span="2" title="{{ __('epembayaran.distribution.title') }}">
                <x-main.dashboard.epembayaran.distribution-chart />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="table-latest" default-span="4" title="{{ __('epembayaran.latest.title') }}">
                <x-main.dashboard.epembayaran.latest-payments />
            </x-main.dashboard.admisi.widget-shell>
        </div>
    </div>
@endsection
