export function initReader() {
    const root = document.getElementById('reader-root');
    if (!root) return;

    const totalPages = parseInt(root.dataset.totalPages || '0', 10);
    const initialPage = parseInt(root.dataset.initialPage || '1', 10);
    const defaultMode = root.dataset.defaultMode || 'vertical';
    const progressUrl = root.dataset.progressUrl || '';

    const modeToggleBtn = document.getElementById('reader-mode-toggle');
    const chapterSelect = document.getElementById('reader-chapter-select');
    const pagedControls = document.getElementById('paged-controls');
    const prevPageBtn = document.getElementById('paged-prev-btn');
    const nextPageBtn = document.getElementById('paged-next-btn');
    const currentPageLabel = document.getElementById('current-page-num');
    const pageItems = Array.from(document.querySelectorAll('.reader-page-item'));

    if (chapterSelect) {
        chapterSelect.addEventListener('change', () => {
            if (chapterSelect.value) {
                window.location.href = chapterSelect.value;
            }
        });
    }

    pageItems.forEach((item) => {
        const img = item.querySelector('.reader-page-img');
        const loader = item.querySelector('.page-loader');
        const errorBox = item.querySelector('.page-error');
        const retryBtn = item.querySelector('.retry-page-btn');

        if (!img) return;

        const markLoaded = () => {
            loader?.classList.add('hidden');
            errorBox?.classList.add('hidden');
            errorBox?.classList.remove('flex');
            img.classList.remove('opacity-0', 'hidden');
        };

        const markError = () => {
            loader?.classList.add('hidden');
            img.classList.add('hidden');
            errorBox?.classList.remove('hidden');
            errorBox?.classList.add('flex');
        };

        if (img.complete) {
            if (img.naturalWidth > 0) {
                markLoaded();
            } else {
                markError();
            }
        } else {
            img.addEventListener('load', markLoaded);
            img.addEventListener('error', markError);
        }

        retryBtn?.addEventListener('click', () => {
            errorBox?.classList.add('hidden');
            errorBox?.classList.remove('flex');
            loader?.classList.remove('hidden');
            img.classList.remove('hidden');
            img.classList.add('opacity-0');
            const baseSrc = img.dataset.src || img.src;
            const separator = baseSrc.includes('?') ? '&' : '?';
            img.src = `${baseSrc}${separator}retry=${Date.now()}`;
        });
    });

    if (totalPages === 0) return;

    let currentMode = localStorage.getItem('mv_reader_mode') || defaultMode;
    let currentPage = Math.min(Math.max(initialPage, 1), totalPages);
    let progressTimer = null;

    const sendProgress = (pageNumber) => {
        if (!progressUrl || !window.axios) return;
        clearTimeout(progressTimer);
        progressTimer = setTimeout(() => {
            window.axios.post(progressUrl, {
                provider: root.dataset.provider,
                external_id: root.dataset.externalId,
                chapter_id: root.dataset.chapterId,
                last_page: pageNumber,
                total_pages: totalPages,
            }).catch(() => {});
        }, 600);
    };

    const renderMode = () => {
        const isPaged = currentMode === 'paged';

        if (modeToggleBtn) {
            modeToggleBtn.textContent = isPaged ? 'Mode: Halaman' : 'Mode: Vertical';
        }

        if (pagedControls) {
            pagedControls.classList.toggle('hidden', !isPaged);
        }

        pageItems.forEach((item) => {
            const pageNum = parseInt(item.dataset.pageIndex || '1', 10);
            if (!isPaged) {
                item.classList.remove('hidden');
            } else {
                item.classList.toggle('hidden', pageNum !== currentPage);
            }
        });

        if (currentPageLabel) {
            currentPageLabel.textContent = String(currentPage);
        }
        if (prevPageBtn) {
            prevPageBtn.disabled = currentPage <= 1;
        }
        if (nextPageBtn) {
            nextPageBtn.disabled = currentPage >= totalPages;
        }
    };

    const goToPage = (page) => {
        const target = Math.min(Math.max(page, 1), totalPages);
        if (target === currentPage && currentMode === 'paged') return;
        currentPage = target;
        renderMode();
        sendProgress(currentPage);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    modeToggleBtn?.addEventListener('click', () => {
        currentMode = currentMode === 'vertical' ? 'paged' : 'vertical';
        localStorage.setItem('mv_reader_mode', currentMode);
        renderMode();
    });

    prevPageBtn?.addEventListener('click', () => goToPage(currentPage - 1));
    nextPageBtn?.addEventListener('click', () => goToPage(currentPage + 1));

    document.addEventListener('keydown', (event) => {
        if (currentMode !== 'paged') return;
        if (event.key === 'ArrowRight') goToPage(currentPage + 1);
        if (event.key === 'ArrowLeft') goToPage(currentPage - 1);
    });

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            if (currentMode !== 'vertical') return;
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const pageIdx = parseInt(entry.target.dataset.pageIndex || '1', 10);
                    if (pageIdx !== currentPage) {
                        currentPage = pageIdx;
                        sendProgress(currentPage);
                    }
                }
            });
        }, { threshold: 0.45 });

        pageItems.forEach((item) => observer.observe(item));
    }

    renderMode();

    const floatingHud = document.getElementById('reader-floating-hud');
    if (floatingHud) {
        const floatingBar = document.getElementById('reader-floating-bar');
        const floatingSide = document.getElementById('reader-floating-side');
        const chapterBtn = document.getElementById('hud-chapter-btn');
        const chapterPopover = document.getElementById('hud-chapter-popover');
        const modeBtn = document.getElementById('hud-mode-btn');
        const modePopover = document.getElementById('hud-mode-popover');
        const modeVerticalBtn = document.getElementById('hud-mode-vertical');
        const modePagedBtn = document.getElementById('hud-mode-paged');
        const autoBtn = document.getElementById('hud-auto-btn');
        const autoPlayIcon = document.getElementById('hud-auto-play-icon');
        const autoPauseIcon = document.getElementById('hud-auto-pause-icon');
        const autoLabel = document.getElementById('hud-auto-label');
        const scrollBtn = document.getElementById('hud-scroll-btn');
        const scrollIcon = document.getElementById('hud-scroll-icon');
        const readerFooter = document.getElementById('reader-footer');

        let hudVisible = false;
        let hudTimer = null;
        let autoScrolling = false;
        let autoFrameId = null;

        const syncModeButtons = () => {
            const isVertical = currentMode !== 'paged';
            if (modeVerticalBtn) {
                modeVerticalBtn.className = isVertical
                    ? 'px-3 py-2 rounded-xl border border-mv-primary bg-mv-primary text-[#0B0C0F] text-xs font-extrabold transition-colors'
                    : 'px-3 py-2 rounded-xl border border-mv-border bg-mv-bg text-mv-muted hover:text-white text-xs font-bold transition-colors';
            }
            if (modePagedBtn) {
                modePagedBtn.className = !isVertical
                    ? 'px-3 py-2 rounded-xl border border-mv-primary bg-mv-primary text-[#0B0C0F] text-xs font-extrabold transition-colors'
                    : 'px-3 py-2 rounded-xl border border-mv-border bg-mv-bg text-mv-muted hover:text-white text-xs font-bold transition-colors';
            }
        };

        const closePopovers = () => {
            chapterPopover?.classList.add('hidden');
            modePopover?.classList.add('hidden');
        };

        const isPopoverOpen = () => {
            const chOpen = chapterPopover && !chapterPopover.classList.contains('hidden');
            const mdOpen = modePopover && !modePopover.classList.contains('hidden');
            return Boolean(chOpen || mdOpen);
        };

        const clearHudTimer = () => {
            if (hudTimer) {
                clearTimeout(hudTimer);
                hudTimer = null;
            }
        };

        const hideHud = () => {
            clearHudTimer();
            hudVisible = false;
            closePopovers();
            floatingHud.setAttribute('aria-hidden', 'true');
            floatingHud.classList.add('opacity-0', 'pointer-events-none');
            floatingHud.classList.remove('opacity-100');
        };

        const scheduleAutoHide = () => {
            clearHudTimer();
            if (isPopoverOpen()) return;
            hudTimer = setTimeout(() => {
                hideHud();
            }, 4000);
        };

        const showHud = () => {
            hudVisible = true;
            syncModeButtons();
            floatingHud.setAttribute('aria-hidden', 'false');
            floatingHud.classList.remove('opacity-0', 'pointer-events-none');
            floatingHud.classList.add('opacity-100');
            scheduleAutoHide();
        };

        const stopAutoScroll = () => {
            autoScrolling = false;
            if (autoFrameId) {
                cancelAnimationFrame(autoFrameId);
                autoFrameId = null;
            }
            autoBtn?.classList.remove('bg-mv-primary/15');
            autoPlayIcon?.classList.remove('hidden');
            autoPauseIcon?.classList.add('hidden');
            if (autoLabel) autoLabel.textContent = 'Auto';
        };

        const startAutoScroll = () => {
            if (currentMode === 'paged') {
                currentMode = 'vertical';
                localStorage.setItem('mv_reader_mode', currentMode);
                renderMode();
                syncModeButtons();
            }
            autoScrolling = true;
            autoBtn?.classList.add('bg-mv-primary/15');
            autoPlayIcon?.classList.add('hidden');
            autoPauseIcon?.classList.remove('hidden');
            if (autoLabel) autoLabel.textContent = 'Stop';

            let lastTime = performance.now();
            const step = (now) => {
                if (!autoScrolling) return;
                const delta = Math.min(now - lastTime, 64);
                lastTime = now;
                window.scrollBy(0, (delta / 16.67) * 1.15);

                const atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;
                if (atBottom) {
                    stopAutoScroll();
                    return;
                }
                autoFrameId = requestAnimationFrame(step);
            };
            autoFrameId = requestAnimationFrame(step);
        };

        chapterBtn?.addEventListener('click', (event) => {
            event.stopPropagation();
            modePopover?.classList.add('hidden');
            chapterPopover?.classList.toggle('hidden');
            if (isPopoverOpen()) {
                clearHudTimer();
            } else {
                scheduleAutoHide();
            }
        });

        modeBtn?.addEventListener('click', (event) => {
            event.stopPropagation();
            chapterPopover?.classList.add('hidden');
            syncModeButtons();
            modePopover?.classList.toggle('hidden');
            if (isPopoverOpen()) {
                clearHudTimer();
            } else {
                scheduleAutoHide();
            }
        });

        modeVerticalBtn?.addEventListener('click', (event) => {
            event.stopPropagation();
            currentMode = 'vertical';
            localStorage.setItem('mv_reader_mode', currentMode);
            renderMode();
            syncModeButtons();
            scheduleAutoHide();
        });

        modePagedBtn?.addEventListener('click', (event) => {
            event.stopPropagation();
            stopAutoScroll();
            currentMode = 'paged';
            localStorage.setItem('mv_reader_mode', currentMode);
            renderMode();
            syncModeButtons();
            scheduleAutoHide();
        });

        autoBtn?.addEventListener('click', (event) => {
            event.stopPropagation();
            closePopovers();
            if (autoScrolling) {
                stopAutoScroll();
            } else {
                startAutoScroll();
            }
            scheduleAutoHide();
        });

        const updateScrollArrow = () => {
            if (!scrollIcon) return;
            const nearBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 280;
            scrollIcon.classList.toggle('rotate-180', nearBottom);
        };

        window.addEventListener('scroll', updateScrollArrow, { passive: true });
        updateScrollArrow();

        scrollBtn?.addEventListener('click', (event) => {
            event.stopPropagation();
            closePopovers();
            const nearBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 280;
            if (nearBottom) {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else if (readerFooter) {
                readerFooter.scrollIntoView({ behavior: 'smooth', block: 'end' });
            } else {
                window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'smooth' });
            }
            scheduleAutoHide();
        });

        [floatingBar, floatingSide, chapterPopover, modePopover].forEach((el) => {
            el?.addEventListener('mouseenter', clearHudTimer);
            el?.addEventListener('mouseleave', () => {
                if (hudVisible) scheduleAutoHide();
            });
            el?.addEventListener('click', (event) => event.stopPropagation());
        });

        document.addEventListener('click', (event) => {
            const target = event.target;
            if (!(target instanceof Element)) return;

            if (target.closest('a, button, select, input, textarea, label, #reader-topbar, #reader-footer, #paged-controls, #reader-floating-hud')) {
                return;
            }

            if (window.getSelection && window.getSelection().toString().length > 0) {
                return;
            }

            if (hudVisible) {
                hideHud();
            } else {
                showHud();
            }
        });
    }
}
