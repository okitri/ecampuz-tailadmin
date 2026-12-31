/**
 * Tabel Tarif per Angkatan ePembayaran (Pengaturan -> Tarif & Potongan
 * -> Tarif per Angkatan) — mengikuti
 * Pengaturan Preferensi user (Alpine.store('preferences')):
 * - pagination "paged" (default): 10 baris per halaman + Previous/Next.
 * - pagination "infinite": batch berikutnya termuat otomatis saat sentinel
 *   di dalam area scroll tabel mendekati bawah.
 * - rowActions "all" (default): tombol mata & pensil tampil di baris;
 *   "menu": mata + menu titik-tiga (Detail & Ubah).
 * Dikelola langsung di ePembayaran (tambah/ubah new page). Penghapusan
 * massal tidak tersedia (tombol Hapus di samping Tambah diabaikan),
 * jadi tidak ada seleksi/mass action.
 * Pencarian, filter, dan pengurutan me-reset ke halaman/batch pertama.
 * URL endpoint & string pesan dibaca dari atribut data-* pada elemen root.
 */
export default function registerEpembayaranTarifPerAngkatanTable(Alpine) {
    Alpine.data("epembayaranTarifPerAngkatanTable", () => ({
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
        angkatanFilter: "all",
        jenisFilter: "all",
        sort: "",
        direction: "desc",
        // Default kolom tampil: Program Studi & Waktu Kuliah tersembunyi
        // (bisa dimunculkan lewat menu Kolom).
        columns: {
            angkatan: true,
            jenis_pembayaran: true,
            gelombang: true,
            program_studi: false,
            jalur_masuk: true,
            pembayaran_awal: true,
            pembayaran_akhir: true,
            waktu_kuliah: false,
            tarif: true,
            skema_cicilan: true,
        },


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
                show: this.$el.dataset.showUrl,
                edit: this.$el.dataset.editUrl,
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
            if (this.angkatanFilter !== "all") params.set("angkatan", this.angkatanFilter);
            if (this.jenisFilter !== "all") params.set("jenis_pembayaran", this.jenisFilter);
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
            return this.angkatanFilter !== "all" || this.jenisFilter !== "all";
        },

        setAngkatanFilter(value) {
            this.angkatanFilter = value;
            this.reset();
        },

        setJenisFilter(value) {
            this.jenisFilter = value;
            this.reset();
        },

        resetFilters() {
            this.angkatanFilter = "all";
            this.jenisFilter = "all";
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

        // --- Detail (new page; medium detail mengikuti field > 6) ----------
        showUrl(id) {
            return this.urlFor(this.urls.show, id);
        },

        editUrl(id) {
            return this.urlFor(this.urls.edit, id);
        },

        // --- Export & cetak -------------------------------------------------
        async exportCsv() {
            try {
                const { response, payload } = await this.requestJson(
                    `${this.urls.data}?${this.params(1, "all")}`,
                );
                if (!response.ok) throw new Error("export-failed");

                const headers = ["No", "Angkatan", "Jenis Pembayaran", "Gelombang", "Program Studi", "Jalur Masuk", "Pembayaran Awal", "Pembayaran Akhir", "Waktu Kuliah", "Tarif", "Skema Cicilan"];
                const lines = (payload.data ?? []).map((row) =>
                    [row.no, row.angkatan, row.jenis_pembayaran, row.gelombang, row.program_studi, row.jalur_masuk, row.pembayaran_awal, row.pembayaran_akhir, row.waktu_kuliah, row.tarif, row.skema_label]
                        .map((value) => `"${String(value).replaceAll('"', '""')}"`)
                        .join(","),
                );
                const csv = `\uFEFF${[headers.join(","), ...lines].join("\n")}`;

                const blob = new Blob([csv], { type: "text/csv;charset=utf-8" });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = "tarif-per-angkatan.csv";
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
