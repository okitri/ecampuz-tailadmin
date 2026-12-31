@extends('layouts.app')

@section('content')
    {{-- Dashboard customizer — standar untuk semua dashboard (lihat design-rules.md §4).
         State filter eSPMI hidup di scope yang sama agar ikut tersimpan pola customizer. --}}
    <div x-data="{
            customize: false,
            showInfo: true,
            dragId: null,
            handleId: null,
            widgets: {},
            titles: {},
            storageKey: 'ecampuz-espmi-dashboard-layout-v1',
            defaults: { 'stat-auditee': 1, 'stat-institutions': 1, 'stat-standards': 1, 'stat-high-risk': 1, 'chart-readiness': 2, 'chart-average-standard': 2, 'chart-average-sub': 2, 'chart-risk': 2 },
            institutionFilter: 'BAN-PT',
            yearFilter: '2026',
            auditeeFilter: '{{ __('espmi.auditee.auditor') }}',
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

        <x-main.dashboard.espmi.page-header />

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

        <x-main.dashboard.espmi.dashboard-filters />

        {{-- Widget grid (4 columns on xl; spans applied per widget, see widget-shell) --}}
        <div x-ref="grid" data-tour-step
            data-tour-title="{{ __('tour.dashboard.gridTitle') }}"
            data-tour-desc="{{ __('tour.dashboard.gridDesc') }}"
            @dragover="dragOver($event)" class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-main.dashboard.admisi.widget-shell id="stat-auditee" default-span="1" title="{{ __('espmi.stats.auditee') }}">
                <x-main.dashboard.admisi.stat-card icon="clipboard-check" color="brand"
                    label="{{ __('espmi.stats.auditee') }}"
                    value="54"
                    caption="{{ __('espmi.stats.auditeeCaption') }}" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="stat-institutions" default-span="1" title="{{ __('espmi.stats.institutions') }}">
                <x-main.dashboard.admisi.stat-card icon="clipboard-list" color="info"
                    label="{{ __('espmi.stats.institutions') }}"
                    value="37"
                    caption="{{ __('espmi.stats.institutionsCaption') }}" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="stat-standards" default-span="1" title="{{ __('espmi.stats.standards') }}">
                <x-main.dashboard.admisi.stat-card icon="clipboard-check" color="success"
                    label="{{ __('espmi.stats.standards') }}"
                    value="2.569"
                    caption="{{ __('espmi.stats.standardsCaption') }}" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="stat-high-risk" default-span="1" title="{{ __('espmi.stats.highRisk') }}">
                <x-main.dashboard.admisi.stat-card icon="briefcase" color="error"
                    label="{{ __('espmi.stats.highRisk') }}"
                    value="18"
                    caption="{{ __('espmi.stats.highRiskCaption') }}" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="chart-readiness" default-span="2" title="{{ __('espmi.readiness.title') }}">
                <x-main.dashboard.espmi.readiness-chart />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="chart-average-standard" default-span="2" title="{{ __('espmi.average.title') }}">
                <x-main.dashboard.espmi.average-chart variant="standard" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="chart-average-sub" default-span="2" title="{{ __('espmi.average.title') }}">
                <x-main.dashboard.espmi.average-chart variant="sub" />
            </x-main.dashboard.admisi.widget-shell>

            <x-main.dashboard.admisi.widget-shell id="chart-risk" default-span="2" title="{{ __('espmi.risk.title') }}">
                <x-main.dashboard.espmi.risk-chart />
            </x-main.dashboard.admisi.widget-shell>
        </div>
    </div>
@endsection
