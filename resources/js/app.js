import { createPopper } from "@popperjs/core";
import Alpine from "alpinejs";
import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";
import "./bootstrap";
import initCharts from "./components/chart";
import registerEpembayaranFakultasTable from "./components/epembayaran-fakultas-table";
import registerEpembayaranJenjangTable from "./components/epembayaran-jenjang-table";
import registerEpembayaranTarifPerAngkatanForm from "./components/epembayaran-tarif-per-angkatan-form";
import registerEpembayaranTarifPerAngkatanTable from "./components/epembayaran-tarif-per-angkatan-table";
import registerEpembayaranProgramStudiTable from "./components/epembayaran-program-studi-table";
import registerEpembayaranMahasiswaTable from "./components/epembayaran-mahasiswa-table";
import registerPeriodeTable from "./components/periode-table";
import registerProgramStudiForm from "./components/program-studi-form";
import registerProgramStudiTable from "./components/program-studi-table";
import registerUi from "./ui";
import initTour from "./ui/tour";

window.Alpine = Alpine;
window.createPopper = createPopper;
window.flatpickr = flatpickr;

// Register Alpine.js components before initializing
Alpine.data("dropdown", () => ({
    open: false,
    toggle() {
        this.open = !this.open;
        if (this.open) this.position();
    },
    position() {
        this.$nextTick(() => {
            const button = this.$el;
            const dropdown = this.$refs.dropdown;
            const rect = button.getBoundingClientRect();

            // Apply initial styles to ensure measurement is possible
            dropdown.style.position = "fixed";
            dropdown.style.zIndex = "999";

            const isRtl = document.documentElement.getAttribute("dir") === "rtl";
            if (isRtl) {
                dropdown.style.left = `${rect.left}px`;
                dropdown.style.right = "auto";
            } else {
                dropdown.style.right = `${window.innerWidth - rect.right - 13}px`;
                dropdown.style.left = "auto";
            }

            const dropdownHeight = Math.max(dropdown.offsetHeight, 0);
            const spaceBelow = window.innerHeight - rect.bottom;
            const spaceAbove = rect.top;

            if (spaceBelow < dropdownHeight && spaceAbove > spaceBelow) {
                dropdown.style.top = `${rect.top - dropdownHeight}px`;
            } else {
                dropdown.style.top = `${rect.bottom}px`;
            }
        });
    },
    init() {
        this.$watch("open", (value) => {
            if (value) this.position();
        });
    },
}));

registerUi(Alpine);
initTour();
registerPeriodeTable(Alpine);
registerProgramStudiTable(Alpine);
registerEpembayaranMahasiswaTable(Alpine);
registerEpembayaranFakultasTable(Alpine);
registerEpembayaranJenjangTable(Alpine);
registerEpembayaranTarifPerAngkatanTable(Alpine);
registerEpembayaranTarifPerAngkatanForm(Alpine);
registerEpembayaranProgramStudiTable(Alpine);
registerProgramStudiForm(Alpine);

// Bahasa hanya Inggris & Indonesia (teks UI selalu Inggris; pilihan hanya
// memengaruhi arah layout). Bahasa Indonesia tidak memakai RTL.
Alpine.store("direction", {
    languages: [
        { id: "en", name: "English", shortName: "English", flag: "flag-us.svg" },
        { id: "id", name: "Bahasa Indonesia", shortName: "Indonesia", flag: "flag-id.svg" },
    ],
    locale: localStorage.getItem("locale") === "id" ? "id" : "en",
    get current() {
        return this.languages.find((l) => l.id === this.locale) || this.languages[0];
    },
    select(id) {
        this.locale = id;
        localStorage.setItem("locale", id);
        // Keduanya LTR: paksa keluar dari RTL lama (mis. Arabic) agar tidak nyangkut.
        localStorage.setItem("dir", "ltr");
        document.documentElement.setAttribute("dir", "ltr");
    },
});


// Preferensi tampilan tabel per pengguna (diatur di halaman Pengaturan >
// Pengaturan Preferensi; disimpan di localStorage peramban ini).
// - rowActions: "all" (semua aksi ikon tampil, default) | "menu" (detail + titik-tiga)
// - pagination: "paged" (Previous/Next, default) | "infinite" (scroll tanpa akhir)
Alpine.store("preferences", {
    rowActions: localStorage.getItem("pref-row-actions") === "menu" ? "menu" : "all",
    pagination: localStorage.getItem("pref-pagination") === "infinite" ? "infinite" : "paged",
    setRowActions(value) {
        this.rowActions = value === "menu" ? "menu" : "all";
        localStorage.setItem("pref-row-actions", this.rowActions);
        window.dispatchEvent(new CustomEvent("preferences-changed", { detail: { rowActions: this.rowActions } }));
    },
    setPagination(value) {
        this.pagination = value === "infinite" ? "infinite" : "paged";
        localStorage.setItem("pref-pagination", this.pagination);
        window.dispatchEvent(new CustomEvent("preferences-changed", { detail: { pagination: this.pagination } }));
    },
});

Alpine.start();


// Initialize components on DOM ready
document.addEventListener("DOMContentLoaded", () => {
    // Map imports
    if (document.querySelector("#mapOne")) {
        import("./components/maps/world-map").then((module) => module.initMap());
    }
    // Chart imports
    initCharts();

    // Calendar init
    if (document.querySelector("#calendar")) {
        import("./components/calendar/init").then((module) => module.calendarInit());
    }

    // copy button
    const copyInput = document.getElementById("copy-input");
    if (copyInput) {
        // Select the copy button and input field
        const copyButton = document.getElementById("copy-button");
        const copyText = document.getElementById("copy-text");
        const websiteInput = document.getElementById("website-input");

        // Event listener for the copy button
        copyButton.addEventListener("click", () => {
            // Copy the input value to the clipboard
            navigator.clipboard.writeText(websiteInput.value).then(() => {
                // Change the text to "Copied"
                copyText.textContent = "Copied";

                // Reset the text back to "Copy" after 2 seconds
                setTimeout(() => {
                    copyText.textContent = "Copy";
                }, 2000);
            });
        });
    }
});
