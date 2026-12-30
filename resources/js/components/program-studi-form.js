/**
 * Form tambah/ubah Program Studi (new page — Form Complexity-Based Pattern).
 *
 * Dipisahkan dari Blade agar tidak ada string JS di dalam atribut x-data:
 * data awal & konfigurasi submit dibaca dari atribut data-* pada elemen root
 * yang diisi Blade dari route/model (JSON aman). Submit memakai fetch JSON
 * ke endpoint store/update yang sama; sukses -> kembali ke halaman list.
 */
export default function registerProgramStudiForm(Alpine) {
    Alpine.data("programStudiForm", () => ({
        form: {},
        formErrors: {},
        formError: "",
        formSaving: false,
        submitUrl: "",
        submitMethod: "POST",
        indexUrl: "",
        saveErrorMessage: "",

        init() {
            try {
                this.form = JSON.parse(this.$el.dataset.initialForm || "{}");
            } catch (e) {
                this.form = {};
            }
            this.submitUrl = this.$el.dataset.submitUrl || "";
            this.submitMethod = (this.$el.dataset.submitMethod || "POST").toUpperCase();
            this.indexUrl = this.$el.dataset.indexUrl || "";
            this.saveErrorMessage = this.$el.dataset.saveError || "";

            this.$nextTick(() => this.$refs.kodeInput?.focus());
        },

        csrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.content ?? "";
        },

        async submitForm() {
            if (this.formSaving) return;
            this.formSaving = true;
            this.formErrors = {};
            this.formError = "";

            const payloadBody = {
                ...this.form,
                label_no_pendaftaran: this.form.label_no_pendaftaran?.trim() || null,
                passing_grade:
                    this.form.passing_grade === "" || this.form.passing_grade === null
                        ? null
                        : Number(this.form.passing_grade),
            };

            try {
                const response = await fetch(this.submitUrl, {
                    method: this.submitMethod,
                    headers: {
                        Accept: "application/json",
                        "Content-Type": "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                        "X-CSRF-TOKEN": this.csrfToken(),
                    },
                    body: JSON.stringify(payloadBody),
                });
                const payload = await response.json().catch(() => ({}));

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

                window.location.href = this.indexUrl;
            } catch (e) {
                this.formError = this.saveErrorMessage;
            } finally {
                this.formSaving = false;
            }
        },
    }));
}
