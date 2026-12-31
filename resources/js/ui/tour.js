import { autoUpdate, computePosition, flip, offset, shift } from "@floating-ui/dom";

/**
 * Help tutorial (guided tour) halaman/menu — standar project ini.
 *
 * Pengganti ringan driver.js tanpa dependency tambahan: menyorot elemen
 * target satu per satu dan menampilkan popover langkah (judul, deskripsi,
 * Sebelumnya/Lanjut/Selesai). Terpicu oleh tombol `[data-tour-trigger]`
 * (komponen `<x-common.help-tour>` — ikon bantuan di kiri tombol aksi).
 *
 * Langkah dideklarasikan di Blade lewat atribut pada elemen yang disorot:
 *   data-tour-step
 *   data-tour-title="Judul langkah"
 *   data-tour-desc="Deskripsi langkah"
 *   data-tour-placement="bottom|top|left|right" (opsional)
 * Urutan langkah mengikuti urutan DOM. Langkah yang tersembunyi (x-show)
 * otomatis dilewati. Keyboard: Esc menutup, panah kiri/kanan berpindah
 * langkah.
 */
const HIGHLIGHT_PADDING = 6;

const DEFAULT_LABELS = {
    prev: "Sebelumnya",
    next: "Lanjut",
    done: "Selesai",
    close: "Tutup",
    stepOf: "Langkah :current dari :total",
};

let active = null;

function isVisible(el) {
    if (!el || !el.isConnected) return false;
    const style = getComputedStyle(el);
    if (style.display === "none" || style.visibility === "hidden") return false;
    return el.getClientRects().length > 0;
}

function readLabels(trigger) {
    const data = trigger?.dataset ?? {};
    return {
        prev: data.tourPrev || DEFAULT_LABELS.prev,
        next: data.tourNext || DEFAULT_LABELS.next,
        done: data.tourDone || DEFAULT_LABELS.done,
        close: data.tourClose || DEFAULT_LABELS.close,
        stepOf: data.tourStepOf || DEFAULT_LABELS.stepOf,
    };
}

function formatStep(template, current, total) {
    return template.replace(":current", String(current)).replace(":total", String(total));
}

function startTour(trigger) {
    if (active) stopTour();

    const scopeSelector = trigger?.dataset?.tourScope;
    const scope = scopeSelector ? document.querySelector(scopeSelector) : document;
    if (!scope) return;

    const steps = [...scope.querySelectorAll("[data-tour-step]")].filter(isVisible);
    if (steps.length === 0) return;

    const labels = readLabels(trigger);
    const previousFocus = document.activeElement;
    const root = document.createElement("div");
    root.id = "ecampuz-tour";
    root.className = "fixed inset-0 z-[999999]";
    root.setAttribute("role", "dialog");
    root.setAttribute("aria-modal", "true");
    root.setAttribute("aria-labelledby", "ecampuz-tour-title");
    root.setAttribute("aria-describedby", "ecampuz-tour-desc");

    root.innerHTML = `
        <div data-tour-highlight
            class="pointer-events-none fixed rounded-xl border-2 border-brand-400 transition-all duration-150 ease-out"
            style="box-shadow: 0 0 0 9999px rgba(17, 24, 39, 0.6);"></div>
        <div data-tour-popover
            class="fixed w-[min(340px,calc(100vw-2rem))] rounded-2xl border border-gray-200 bg-white p-4 shadow-theme-lg dark:border-gray-700 dark:bg-gray-800"
            style="left: 0; top: 0; z-index: 1;">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p data-tour-step-label class="text-xs font-medium text-brand-500 dark:text-brand-400"></p>
                    <h3 id="ecampuz-tour-title" data-tour-title class="mt-0.5 text-base font-semibold text-gray-900 dark:text-white/90"></h3>
                </div>
                <button type="button" data-tour-close
                    class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-500 dark:hover:bg-white/5 dark:hover:text-gray-200"
                    aria-label="${labels.close}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>
                </button>
            </div>
            <p id="ecampuz-tour-desc" data-tour-desc class="mt-1.5 text-sm text-gray-500 dark:text-gray-400"></p>
            <div class="mt-4 flex items-center justify-between gap-2">
                <button type="button" data-tour-prev
                    class="inline-flex h-9 items-center justify-center rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                    ${labels.prev}
                </button>
                <button type="button" data-tour-next
                    class="inline-flex h-9 items-center justify-center rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition-colors hover:bg-brand-600">
                    ${labels.next}
                </button>
            </div>
        </div>`;

    const highlight = root.querySelector("[data-tour-highlight]");
    const popover = root.querySelector("[data-tour-popover]");
    const stepLabelEl = root.querySelector("[data-tour-step-label]");
    const titleEl = root.querySelector("[data-tour-title]");
    const descEl = root.querySelector("[data-tour-desc]");
    const prevBtn = root.querySelector("[data-tour-prev]");
    const nextBtn = root.querySelector("[data-tour-next]");
    const closeBtn = root.querySelector("[data-tour-close]");

    let index = 0;
    let cleanupPosition = null;

    const close = () => stopTour();

    const render = () => {
        const step = steps[index];
        if (!step) {
            close();
            return;
        }

        titleEl.textContent = step.dataset.tourTitle || step.getAttribute("aria-label") || "";
        descEl.textContent = step.dataset.tourDesc || "";
        descEl.hidden = !descEl.textContent;
        stepLabelEl.textContent = formatStep(labels.stepOf, index + 1, steps.length);
        prevBtn.disabled = index === 0;
        nextBtn.textContent = index === steps.length - 1 ? labels.done : labels.next;

        step.scrollIntoView({ behavior: "smooth", block: "center", inline: "nearest" });

        if (cleanupPosition) cleanupPosition();
        const update = () => {
            const rect = step.getBoundingClientRect();
            highlight.style.top = `${rect.top - HIGHLIGHT_PADDING}px`;
            highlight.style.left = `${rect.left - HIGHLIGHT_PADDING}px`;
            highlight.style.width = `${rect.width + HIGHLIGHT_PADDING * 2}px`;
            highlight.style.height = `${rect.height + HIGHLIGHT_PADDING * 2}px`;

            computePosition(step, popover, {
                strategy: "fixed",
                placement: step.dataset.tourPlacement || "bottom",
                middleware: [offset(HIGHLIGHT_PADDING + 10), flip({ padding: 12 }), shift({ padding: 12 })],
            }).then(({ x, y }) => {
                popover.style.left = `${Math.round(x)}px`;
                popover.style.top = `${Math.round(y)}px`;
            });
        };
        cleanupPosition = autoUpdate(step, popover, update);
        requestAnimationFrame(update);

        nextBtn.focus({ preventScroll: true });
    };

    const next = () => {
        if (index >= steps.length - 1) {
            close();
            return;
        }
        index += 1;
        render();
    };

    const prev = () => {
        if (index <= 0) return;
        index -= 1;
        render();
    };

    const onKeydown = (event) => {
        if (event.key === "Escape") {
            event.preventDefault();
            close();
        } else if (event.key === "ArrowRight") {
            event.preventDefault();
            next();
        } else if (event.key === "ArrowLeft") {
            event.preventDefault();
            prev();
        }
    };

    prevBtn.addEventListener("click", prev);
    nextBtn.addEventListener("click", next);
    closeBtn.addEventListener("click", close);
    root.addEventListener("click", (event) => {
        if (event.target === root) close();
    });
    document.addEventListener("keydown", onKeydown, true);

    document.body.appendChild(root);
    active = {
        root,
        close,
        onKeydown,
        previousFocus,
        cleanupPosition: () => cleanupPosition?.(),
    };
    render();
}

function stopTour() {
    if (!active) return;
    const { root, onKeydown, previousFocus, cleanupPosition } = active;
    document.removeEventListener("keydown", onKeydown, true);
    cleanupPosition?.();
    root.remove();
    active = null;
    if (previousFocus && typeof previousFocus.focus === "function" && previousFocus.isConnected) {
        previousFocus.focus({ preventScroll: true });
    }
}

export default function initTour() {
    if (window.ecampuzTour) return;

    document.addEventListener("click", (event) => {
        const trigger = event.target.closest("[data-tour-trigger]");
        if (!trigger) return;
        event.preventDefault();
        startTour(trigger);
    });

    window.ecampuzTour = {
        start: startTour,
        stop: stopTour,
    };
}
