import { anchorTo } from './floating';

let uid = 0;

/**
 * Tooltip untuk teks terpotong (truncate) — standar global project.
 *
 * Tooltip hanya muncul bila teks trigger benar-benar terpotong
 * (`scrollWidth > clientWidth` / `scrollHeight > clientHeight`), atau bila
 * `data-tooltip-text` diisi eksplisit. Penundaan tampil 300ms agar tidak
 * mengganggu saat kursor hanya lewat. Posisi mengikuti Floating UI
 * (flip/shift), sama seperti dropdown menu.
 */
export default (config = {}) => ({
    open: false,
    id: `ui-tooltip-${++uid}`,
    cleanup: [],
    timer: null,
    isSub: false,

    get text() {
        return this.$refs.trigger?.dataset.tooltipText || this.$refs.trigger?.textContent?.trim() || '';
    },

    get state() {
        return this.open ? 'open' : 'closed';
    },

    /**
     * Elemen yang benar-benar ter-render di dalam slot (span truncate dsb.).
     * Trigger sendiri adalah wrapper `display:contents` — tidak punya box
     * layout, jadi pengukuran & penjangkaran harus ke anaknya, bukan ke
     * wrapper (kalau tidak, tooltip selalu jatuh ke pojok kiri atas).
     */
    anchorEl() {
        const el = this.$refs.trigger;
        if (!el) return null;
        if (el.clientWidth > 0) return el;
        return el.querySelector('span, p, div, a, button') ?? el;
    },

    /**
     * Apakah teks trigger terpotong oleh `truncate` (atau baris terpotong
     * oleh line-clamp). Bila teks eksplisit diberikan, selalu tampilkan.
     */
    isOverflowing() {
        const el = this.$refs.trigger;
        if (!el) return false;
        if (el.dataset.tooltipText) return true;
        const targets = el.clientWidth > 0 ? [el] : [...el.querySelectorAll('span, p, div')];
        return targets.some((t) => t.scrollWidth > t.clientWidth || t.scrollHeight > t.clientHeight);
    },

    show() {
        if (this.open || !this.isOverflowing()) return;
        clearTimeout(this.timer);
        this.timer = setTimeout(() => {
            this.open = true;
            this.$nextTick(() => this.mount());
        }, 300);
    },

    hide() {
        clearTimeout(this.timer);
        if (!this.open) return;
        this.open = false;
        this.unmount();
    },

    mount() {
        const { wrapper, content } = this.$refs;
        const trigger = this.anchorEl();
        if (!trigger || !wrapper || !content) return;
        const options = JSON.parse(content.dataset.options || '{}');
        this.cleanup.push(anchorTo({
            anchor: trigger,
            wrapper,
            content,
            side: config.side ?? 'top',
            align: config.align ?? 'center',
            sideOffset: config.sideOffset ?? 6,
            alignOffset: 0,
        }));
    },

    unmount() {
        this.cleanup.forEach((fn) => fn());
        this.cleanup = [];
    },

    onTriggerKeydown(event) {
        if (event.key === 'Escape') this.hide();
    },

    destroy() {
        clearTimeout(this.timer);
        this.unmount();
    },
});
