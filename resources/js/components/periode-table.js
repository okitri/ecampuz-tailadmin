/**
 * Tabel Periode eAdmisi — mengikuti Pengaturan Preferensi user
 * (Alpine.store('preferences'), diatur di halaman Pengaturan):
 * - pagination "paged" (default): 10 baris per halaman + Previous/Next.
 * - pagination "infinite": batch berikutnya termuat otomatis saat sentinel
 *   di dalam area scroll tabel mendekati bawah (pola lama).
 * - rowActions "all" (default): semua aksi ikon tampil di baris;
 *   "menu": hanya Detail + menu titik-tiga.
 * Pencarian, filter, dan pengurutan me-reset ke halaman/batch pertama.
 * URL endpoint & template URL dibaca dari atribut data-* pada elemen root
 * (diisi Blade dari route Laravel), string pesan dari data-i18n-*.
 */
export default function registerPeriodeTable(Alpine) {
    Alpine.data("periodeTable", () => ({
        // --- State tabel -------------------------------------------------
        rows: [],
        loading: false,
        loadError: "",
        page: 0,
        lastPage: 1,
        total: 0,
        hasMore: true,
        requestSeq: 0,
        observer: null,
        searchTimer: null,

        // --- State toolbar ----------------------------------------------
        search: "",
        semesterFilter: "all",
        statusFilter: "all",
        sort: "",
        direction: "desc",
        columns: {
            tahun_akademik: true,
            semester: true,
            status: true,
        },
        selected: {},

        // --- State modal -------------------------------------------------
        showForm: false,
        editing: null,
        form: { tahun_akademik: "", semester: "Ganjil", is_active: false },
        formErrors: {},
        formError: "",
        formSaving: false,
        showDetail: false,
        detail: null,
        showDelete: false,
        deleting: null,
        deleteError: "",
        deleteSaving: false,
        showMassDelete: false,
        massError: "",
        massSaving: false,

        // --- Notifikasi --------------------------------------------------
        notice: "",
        noticeError: false,
        noticeTimer: null,

        // --- Konfigurasi (diisi init dari dataset root) ------------------
        urls: {},
        i18n: {},

        init() {
            this.urls = {
                data: this.$el.dataset.endpoint,
                store: this.$el.dataset.storeUrl,
                update: this.$el.dataset.updateUrl,
                activate: this.$el.dataset.activateUrl,
                destroy: this.$el.dataset.destroyUrl,
                massDestroy: this.$el.dataset.massDestroyUrl,
            };
            this.i18n = { ...this.$el.dataset };

            this.$watch("search", () => {
                clearTimeout(this.searchTimer);
                this.searchTimer = setTimeout(() => this.reset(), 400);
            });

            // Preferensi berubah (mis. dari halaman Pengaturan di tab lain):
            // muat ulang ke halaman pertama dengan mode yang sesuai.
            window.addEventListener("preferences-changed", () => this.reset());

            this.$nextTick(() => {
                this.observer = new IntersectionObserver(
                    (entries) => {
                        if (entries.some((entry) => entry.isIntersecting)) {
                            this.loadMore();
                        }
                    },
                    { root: this.$refs.tableScroll ?? null, rootMargin: "320px 0px" },
                );
                if (this.$refs.sentinel) {
                    this.observer.observe(this.$refs.sentinel);
                }
            });

            this.load(true);
        },

        // --- Pemanggilan API --------------------------------------------
        csrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.content ?? "";
        },

        urlFor(template, id) {
            return (template ?? "").replace("__ID__", id);
        },

        params(page, perPage = null) {
            const params = new URLSearchParams({ page: String(page) });
            if (perPage) params.set("per_page", perPage);
            if (this.search.trim()) params.set("q", this.search.trim());
            if (this.semesterFilter !== "all") params.set("semester", this.semesterFilter);
            if (this.statusFilter !== "all") params.set("status", this.statusFilter);
            if (this.sort) {
                params.set("sort", this.sort);
                params.set("direction", this.direction);
            }
            return params;
        },

        async requestJson(url, options = {}) {
            const response = await fetch(url, {
                ...options,
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": this.csrfToken(),
                    ...(options.headers ?? {}),
                },
            });
            const payload = await response.json().catch(() => ({}));
            return { response, payload };
        },

        async load(reset = false) {
            if (this.loading) return false;

            const seq = ++this.requestSeq;
            const nextPage = reset ? 1 : this.page + 1;

            this.loading = true;
            if (reset) this.loadError = "";

            try {
                const { response, payload } = await this.requestJson(
                    `${this.urls.data}?${this.params(nextPage)}`,
                );

                // Abaikan respons basi (mis. reset beruntun saat mengetik).
                if (seq !== this.requestSeq) return false;
                if (!response.ok) throw new Error("load-failed");

                const incoming = payload.data ?? [];
                const paged = this.$store.preferences.pagination === "paged";
                if (reset || paged) {
                    this.rows = incoming;
                } else {
                    const known = new Set(this.rows.map((row) => row.id));
                    this.rows = [
                        ...this.rows,
                        ...incoming.filter((row) => !known.has(row.id)),
                    ];
                }

                this.page = payload.meta?.current_page ?? nextPage;
                this.lastPage = payload.meta?.last_page ?? 1;
                this.total = payload.meta?.total ?? this.rows.length;
                this.hasMore = payload.meta?.has_more ?? this.page < this.lastPage;

                return true;
            } catch (error) {
                if (seq === this.requestSeq) {
                    this.loadError = this.i18n.loadError ?? "";
                }
                return false;
            } finally {
                if (seq === this.requestSeq) {
                    this.loading = false;
                    // IntersectionObserver hanya menembak saat sentinel
                    // melintasi viewport; bila sentinel masih dalam jangkauan
                    // setelah batch baru ditambahkan, tidak ada event baru —
                    // jadi periksa posisi sentinel sendiri dan lanjutkan
                    // memuat batch berikutnya sampai sentinel terdorong keluar
                    // jangkauan atau data habis (infinite scroll murni).
                    this.$nextTick(() => this.maybeLoadMore());
                }
            }
        },

        loadMore() {
            if (this.$store.preferences.pagination !== "infinite") return;
            if (this.loading || !this.hasMore) return;
            this.load(false);
        },

        sentinelInRange() {
            const sentinel = this.$refs.sentinel;
            if (!sentinel) return false;
            const rect = sentinel.getBoundingClientRect();
            const container = this.$refs.tableScroll;
            if (container) {
                const box = container.getBoundingClientRect();
                return rect.top <= box.bottom + 320 && rect.bottom >= box.top - 320;
            }
            return rect.top <= window.innerHeight + 320 && rect.bottom >= -320;
        },

        maybeLoadMore() {
            if (this.$store.preferences.pagination !== "infinite") return;
            if (this.loading || !this.hasMore || this.rows.length === 0) return;
            if (this.sentinelInRange()) this.loadMore();
        },

        // --- Pagination Previous/Next (mode "paged") -----------------------
        get isPaged() {
            return this.$store.preferences.pagination === "paged";
        },

        get isInfinite() {
            return this.$store.preferences.pagination === "infinite";
        },

        pageText() {
            return (this.i18n.pageOf ?? "").replace("{current}", this.page || 1).replace("{total}", this.lastPage);
        },

        goToPage(target) {
            const next = Math.min(Math.max(Number(target) || 1, 1), this.lastPage || 1);
            if (next === this.page || this.loading) return;
            this.selected = {};
            this.loadError = "";
            const seq = ++this.requestSeq;
            this.loading = true;
            this.requestJson(`${this.urls.data}?${this.params(next)}`)
                .then(({ response, payload }) => {
                    if (seq !== this.requestSeq) return;
                    if (!response.ok) throw new Error("load-failed");
                    this.rows = payload.data ?? [];
                    this.page = payload.meta?.current_page ?? next;
                    this.lastPage = payload.meta?.last_page ?? 1;
                    this.total = payload.meta?.total ?? this.rows.length;
                    this.hasMore = payload.meta?.has_more ?? this.page < this.lastPage;
                })
                .catch(() => {
                    if (seq === this.requestSeq) this.loadError = this.i18n.loadError ?? "";
                })
                .finally(() => {
                    if (seq === this.requestSeq) this.loading = false;
                });
        },

        get pages() {
            const total = this.lastPage || 1;
            const current = this.page || 1;
            if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
            if (current <= 4) return [1, 2, 3, 4, 5, "ellipsis-end", total];
            if (current >= total - 3) return [1, "ellipsis-start", total - 4, total - 3, total - 2, total - 1, total];
            return [1, "ellipsis-start", current - 1, current, current + 1, "ellipsis-end", total];
        },

        prevPage() {
            this.goToPage(this.page - 1);
        },

        nextPage() {
            this.goToPage(this.page + 1);
        },

        reset() {
            this.selected = {};
            this.page = 0;
            this.hasMore = true;
            this.loadError = "";
            // Paksa muat ulang walau request sebelumnya masih berjalan:
            // naikkan seq agar respons lama diabaikan, lalu bebaskan loading.
            this.requestSeq++;
            this.loading = false;
            this.load(true);
        },

        // --- Filter & sortir --------------------------------------------
        get showingText() {
            return (this.i18n.showing ?? "")
                .replace("{shown}", this.rows.length)
                .replace("{total}", this.total);
        },

        get hasActiveFilter() {
            return this.semesterFilter !== "all" || this.statusFilter !== "all";
        },

        setSemesterFilter(value) {
            this.semesterFilter = value;
            this.reset();
        },

        setStatusFilter(value) {
            this.statusFilter = value;
            this.reset();
        },

        resetFilters() {
            this.semesterFilter = "all";
            this.statusFilter = "all";
            this.reset();
        },

        toggleSort(field) {
            if (this.sort === field) {
                this.direction = this.direction === "asc" ? "desc" : "asc";
            } else {
                this.sort = field;
                this.direction = "asc";
            }
            this.reset();
        },

        // --- Seleksi baris & mass action -----------------------------------
        get selectedCount() {
            return Object.keys(this.selected).filter(
                (id) => this.selected[id],
            ).length;
        },

        get selectedText() {
            return (this.i18n.selectedCount ?? "").replace(
                "{count}",
                this.selectedCount,
            );
        },

        get massDeleteText() {
            return (this.i18n.massDeleteDesc ?? "").replace(
                "{count}",
                this.selectedCount,
            );
        },

        clearSelection() {
            this.selected = {};
        },

        get isAllSelected() {
            return (
                this.rows.length > 0 &&
                this.rows.every((row) => !!this.selected[row.id])
            );
        },

        toggleSelectAll() {
            const next = { ...this.selected };
            const select = !this.isAllSelected;
            this.rows.forEach((row) => {
                if (select) next[row.id] = true;
                else delete next[row.id];
            });
            this.selected = next;
        },

        toggleRow(id) {
            const next = { ...this.selected };
            if (next[id]) delete next[id];
            else next[id] = true;
            this.selected = next;
        },

        // --- Modal form (tambah / ubah) -----------------------------------
        openCreate() {
            this.editing = null;
            this.form = { tahun_akademik: "", semester: "Ganjil", is_active: false };
            this.formErrors = {};
            this.formError = "";
            this.showForm = true;
            this.focusTahunInput();
        },

        openEdit(row) {
            this.editing = row;
            this.form = {
                tahun_akademik: row.tahun_akademik,
                semester: row.semester,
                is_active: row.is_active,
            };
            this.formErrors = {};
            this.formError = "";
            this.showForm = true;
            this.focusTahunInput();
        },

        focusTahunInput() {
            this.$nextTick(() => this.$refs.tahunInput?.focus());
        },

        closeForm() {
            if (this.formSaving) return;
            this.showForm = false;
        },

        async submitForm() {
            if (this.formSaving) return;

            this.formSaving = true;
            this.formErrors = {};
            this.formError = "";

            const isEdit = !!this.editing;
            const url = isEdit
                ? this.urlFor(this.urls.update, this.editing.id)
                : this.urls.store;

            try {
                const { response, payload } = await this.requestJson(url, {
                    method: isEdit ? "PUT" : "POST",
                    body: JSON.stringify(this.form),
                    headers: { "Content-Type": "application/json" },
                });

                if (response.status === 422) {
                    this.formErrors = Object.fromEntries(
                        Object.entries(payload.errors ?? {}).map(([key, messages]) => [
                            key,
                            Array.isArray(messages) ? messages[0] : messages,
                        ]),
                    );
                    this.formError = payload.message ?? "";
                    return;
                }

                if (!response.ok) throw new Error("save-failed");

                this.showForm = false;
                this.notify(payload.message ?? "");
                this.reset();
            } catch (error) {
                this.formError = this.i18n.saveError ?? "";
            } finally {
                this.formSaving = false;
            }
        },

        // --- Modal detail ---------------------------------------------------
        openDetail(row) {
            this.detail = row;
            this.showDetail = true;
        },

        // --- Aksi lainnya ---------------------------------------------------
        async activate(row) {
            try {
                const { response, payload } = await this.requestJson(
                    this.urlFor(this.urls.activate, row.id),
                    { method: "POST" },
                );
                if (!response.ok) throw new Error("activate-failed");

                this.notify(payload.message ?? "");
                // Status aktif hanya satu: muat ulang dari batch pertama.
                this.reset();
            } catch (error) {
                this.notify(this.i18n.saveError ?? "", true);
            }
        },

        requestDelete(row) {
            this.deleting = row;
            this.deleteError = "";
            this.showDelete = true;
        },

        closeDelete() {
            if (this.deleteSaving) return;
            this.showDelete = false;
        },

        async confirmDelete() {
            if (!this.deleting || this.deleteSaving) return;

            this.deleteSaving = true;
            this.deleteError = "";

            try {
                const { response, payload } = await this.requestJson(
                    this.urlFor(this.urls.destroy, this.deleting.id),
                    { method: "DELETE" },
                );

                if (response.status === 422) {
                    this.deleteError = payload.message ?? "";
                    return;
                }

                if (!response.ok) throw new Error("delete-failed");

                this.showDelete = false;
                this.notify(payload.message ?? "");
                this.reset();
            } catch (error) {
                this.deleteError = this.i18n.saveError ?? "";
            } finally {
                this.deleteSaving = false;
            }
        },

        // --- Mass delete (periode aktif selalu dilewati server)--------------
        openMassDelete() {
            if (this.selectedCount === 0) return;
            this.massError = "";
            this.showMassDelete = true;
        },

        closeMassDelete() {
            if (this.massSaving) return;
            this.showMassDelete = false;
        },

        async confirmMassDelete() {
            if (this.selectedCount === 0 || this.massSaving) return;

            this.massSaving = true;
            this.massError = "";

            const ids = Object.keys(this.selected)
                .filter((id) => this.selected[id])
                .map(Number)
                .sort((a, b) => a - b);

            try {
                const { response, payload } = await this.requestJson(
                    this.urls.massDestroy,
                    {
                        method: "POST",
                        body: JSON.stringify({ ids }),
                        headers: { "Content-Type": "application/json" },
                    },
                );

                if (response.status === 422) {
                    this.massError = payload.message ?? "";
                    return;
                }

                if (!response.ok) throw new Error("mass-delete-failed");

                this.showMassDelete = false;
                this.notify(payload.message ?? "");
                this.clearSelection();
                this.reset();
            } catch (error) {
                this.massError = this.i18n.saveError ?? "";
            } finally {
                this.massSaving = false;
            }
        },

        // --- Export & cetak -------------------------------------------------
        async exportCsv() {
            try {
                const { response, payload } = await this.requestJson(
                    `${this.urls.data}?${this.params(1, "all")}`,
                );
                if (!response.ok) throw new Error("export-failed");

                const headers = ["No", "Tahun Akademik", "Periode Semester", "Status"];
                const lines = (payload.data ?? []).map((row) =>
                    [row.no, row.tahun_akademik, row.semester, row.status_label]
                        .map((value) => `"${String(value).replaceAll('"', '""')}"`)
                        .join(","),
                );
                const csv = `\uFEFF${[headers.join(","), ...lines].join("\n")}`;

                const blob = new Blob([csv], { type: "text/csv;charset=utf-8" });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = "periode.csv";
                link.click();
                URL.revokeObjectURL(link.href);
            } catch (error) {
                this.notify(this.i18n.loadError ?? "", true);
            }
        },

        printTable() {
            window.print();
        },

        // --- Notifikasi -------------------------------------------------------
        notify(message, isError = false) {
            if (!message) return;
            this.notice = message;
            this.noticeError = isError;
            clearTimeout(this.noticeTimer);
            this.noticeTimer = setTimeout(() => {
                this.notice = "";
            }, 3500);
        },
    }));
}
