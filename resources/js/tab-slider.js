/**
 * Shared Alpine.js horizontal pill slider controller for /desk and /admin.
 * Keeps active category centered without double-jump scroll glitches.
 */
export function createHorizontalTabSlider({ refName = 'tabScroll', watchKeys = [], visibleWatch = null } = {}) {
    return {
        canScrollLeft: false,
        canScrollRight: false,
        _syncRaf1: null,
        _syncRaf2: null,

        getScrollEl() {
            return this.$refs[refName] || null;
        },

        checkScroll() {
            const el = this.getScrollEl();
            if (!el || el.clientWidth === 0) {
                this.canScrollLeft = false;
                this.canScrollRight = false;
                return;
            }
            const maxScroll = Math.max(0, el.scrollWidth - el.clientWidth);
            this.canScrollLeft = el.scrollLeft > 4;
            this.canScrollRight = el.scrollLeft < (maxScroll - 4);
        },

        scrollTabs(dir) {
            const el = this.getScrollEl();
            if (!el) return;
            const step = Math.max(220, Math.round(el.clientWidth * 0.65));
            const maxScroll = Math.max(0, el.scrollWidth - el.clientWidth);
            const target = dir === 'left'
                ? Math.max(0, el.scrollLeft - step)
                : Math.min(maxScroll, el.scrollLeft + step);
            el.scrollTo({ left: target, behavior: 'smooth' });
        },

        centerActiveTab() {
            const el = this.getScrollEl();
            if (!el || el.clientWidth === 0) return;
            const activeEl = el.querySelector('[data-active="true"]');
            if (!activeEl) {
                this.checkScroll();
                return;
            }
            const maxScroll = Math.max(0, el.scrollWidth - el.clientWidth);
            const target = Math.max(0, Math.min(
                maxScroll,
                activeEl.offsetLeft - (el.clientWidth / 2) + (activeEl.offsetWidth / 2)
            ));
            el.scrollTo({ left: target, behavior: 'smooth' });
            this.checkScroll();
        },

        syncSlider() {
            if (this._syncRaf1) {
                cancelAnimationFrame(this._syncRaf1);
                this._syncRaf1 = null;
            }
            if (this._syncRaf2) {
                cancelAnimationFrame(this._syncRaf2);
                this._syncRaf2 = null;
            }
            this.$nextTick(() => {
                this._syncRaf1 = requestAnimationFrame(() => {
                    this._syncRaf1 = null;
                    this._syncRaf2 = requestAnimationFrame(() => {
                        this._syncRaf2 = null;
                        this.centerActiveTab();
                    });
                });
            });
        },

        init() {
            this.syncSlider();

            const el = this.getScrollEl();
            if (el) {
                if (typeof ResizeObserver !== 'undefined') {
                    new ResizeObserver(() => this.checkScroll()).observe(el);
                }
                el.addEventListener('scroll', () => this.checkScroll(), { passive: true });
                el.addEventListener('scrollend', () => this.checkScroll(), { passive: true });
            }

            if (visibleWatch) {
                this.$watch(visibleWatch.key, (val) => {
                    if (val === visibleWatch.value) {
                        this.syncSlider();
                    }
                });
            }

            watchKeys.forEach((key) => {
                this.$watch(key, () => this.syncSlider());
            });
        },
    };
}

