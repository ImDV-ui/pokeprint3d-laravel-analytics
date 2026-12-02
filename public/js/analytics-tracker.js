(() => {
    const endpoint = document.querySelector('meta[name="analytics-endpoint"]')?.content;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!endpoint || !csrf) return;

    const productIdMeta = document.querySelector('meta[name="analytics-product-id"]')?.content;
    const productId = productIdMeta ? parseInt(productIdMeta, 10) : null;
    const pageStart = Date.now();

    function sendEvent(key, extra = {}) {
        const payload = {
            key,
            product_id: extra.product_id ?? productId,
            value: extra.value ?? null,
            url: window.location.href,
            metadata: extra.metadata ?? {},
        };

        try {
            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
                keepalive: true,
            }).catch(() => {});
        } catch (_) {}
    }

    window.PolyForgeTrack = sendEvent;

    // 1. Track clicks on tagged elements + Rage Click detector
    let lastTarget = null;
    let rapidClicks = 0;
    let rapidTimer = null;

    document.addEventListener('click', (e) => {
        const tracked = e.target.closest('[data-track]');
        const xPct = Math.round((e.clientX / Math.max(window.innerWidth, 1)) * 100);
        const yPct = Math.round((e.clientY / Math.max(window.innerHeight, 1)) * 100);

        if (tracked) {
            const eventKey = tracked.dataset.trackKey || 'ui_click';
            const prodId = tracked.dataset.productId ? parseInt(tracked.dataset.productId, 10) : productId;
            sendEvent(eventKey, {
                product_id: prodId,
                metadata: {
                    element: tracked.dataset.track,
                    label: (tracked.innerText || '').trim().slice(0, 60),
                    x_pct: xPct,
                    y_pct: yPct,
                },
            });
        }

        // Rage click detection (3+ rapid clicks on same element in 900ms)
        if (e.target === lastTarget) {
            rapidClicks++;
            if (rapidClicks === 3) {
                sendEvent('rage_click', {
                    value: rapidClicks,
                    metadata: {
                        element: e.target.tagName + (e.target.id ? '#' + e.target.id : ''),
                        x_pct: xPct,
                        y_pct: yPct,
                    },
                });
            }
        } else {
            lastTarget = e.target;
            rapidClicks = 1;
        }
        clearTimeout(rapidTimer);
        rapidTimer = setTimeout(() => {
            rapidClicks = 0;
            lastTarget = null;
        }, 900);
    });

    // 2. Scroll depth milestones (25%, 50%, 75%, 100%)
    const reachedMilestones = new Set();
    let scrollTicking = false;
    window.addEventListener('scroll', () => {
        if (scrollTicking) return;
        scrollTicking = true;
        requestAnimationFrame(() => {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            if (docHeight > 120) {
                const pct = Math.min(100, Math.round((window.scrollY / docHeight) * 100));
                [25, 50, 75, 100].forEach((m) => {
                    if (pct >= m && !reachedMilestones.has(m)) {
                        reachedMilestones.add(m);
                        sendEvent('scroll_depth', {
                            value: m,
                            metadata: { milestone: m + '%' },
                        });
                    }
                });
            }
            scrollTicking = false;
        });
    }, { passive: true });

    // 3. Time on page / product page exit
    let exitSent = false;
    function sendExitTime() {
        if (exitSent) return;
        exitSent = true;
        const seconds = Math.max(1, Math.round((Date.now() - pageStart) / 1000));
        sendEvent(productId ? 'product_time_on_page' : 'page_exit', {
            value: seconds,
            metadata: {
                seconds,
                max_scroll_pct: reachedMilestones.size ? Math.max(...reachedMilestones) : 0,
            },
        });
    }

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') sendExitTime();
    });
    window.addEventListener('pagehide', sendExitTime);
})();
