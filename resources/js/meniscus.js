/**
 * Meniscus liquid bottom navigation bar controller (responsive mobile dock).
 * Implements the parametric SVG socket path, critically damped spring physics,
 * volume-preserving bead squash, and pointer drag-and-snap interaction.
 */
const clamp = (v, a, b) => (v < a ? a : v > b ? b : v);
const smooth = (t) => t * t * (3 - 2 * t);
const reach = (s, rb, by) => Math.sqrt(Math.max((s + rb) ** 2 - (s - by) ** 2, 1));

function socketPath(g, bx, rb, sL, sR) {
    const { W, H, R } = g;
    const by = 0;
    const wing = (s, side) => {
        const L = s + rb;
        const sx = bx + side * reach(s, rb, by);
        return { sx, tx: sx + ((bx - sx) / L) * s, ty: s + ((by - s) / L) * s };
    };
    const A = wing(sL, -1);
    const B = wing(sR, 1);
    const a0 = Math.atan2(A.ty - by, A.tx - bx);
    const a1 = Math.atan2(B.ty - by, B.tx - bx);
    let sweep = ((a0 - a1) * 180) / Math.PI;
    while (sweep < 0) sweep += 360;
    const large = sweep > 180 ? 1 : 0;
    const n = (v) => v.toFixed(2);

    return (
        `M0 ${n(R)}A${n(R)} ${n(R)} 0 0 1 ${n(R)} 0` +
        `L${n(clamp(A.sx, R, W - R))} 0` +
        `A${n(sL)} ${n(sL)} 0 0 1 ${n(A.tx)} ${n(A.ty)}` +
        `A${n(rb)} ${n(rb)} 0 ${large} 0 ${n(B.tx)} ${n(B.ty)}` +
        `A${n(sR)} ${n(sR)} 0 0 1 ${n(clamp(B.sx, R, W - R))} 0` +
        `L${n(W - R)} 0A${n(R)} ${n(R)} 0 0 1 ${n(W)} ${n(R)}` +
        `L${n(W)} ${n(H - R)}A${n(R)} ${n(R)} 0 0 1 ${n(W - R)} ${n(H)}` +
        `L${n(R)} ${n(H)}A${n(R)} ${n(R)} 0 0 1 0 ${n(H - R)}Z`
    );
}

function mountMeniscusDock(dock) {
    if (!dock || dock.dataset.mnMounted === '1') return null;
    dock.dataset.mnMounted = '1';

    const svg = dock.querySelector('.mn-svg');
    const path = dock.querySelector('.mn-path');
    const bead = dock.querySelector('.mn-bead');
    const tablist = dock.querySelector('[role="tablist"]');
    const tabs = Array.from(dock.querySelectorAll('.mn-tab'));
    if (!svg || !path || !bead || !tabs.length) return null;

    const storageKey = `mn_last_idx_${dock.id || 'dock'}`;
    const geo = { W: 0, H: 0, R: 16, D: 52, RB: 32, S: 11, slots: [], span: 80 };
    const sim = { x: 0, v: 0, target: 0, dragging: false, raf: 0, last: 0 };
    const drag = { pid: -1, startX: 0, suppress: false };
    const stiffness = 140;
    const liquid = 1;

    const prefersReduced = () =>
        typeof window !== 'undefined' &&
        (window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
            document.documentElement.classList.contains('aq-reduce-motion'));

    const activeIndex = () => {
        const idx = tabs.findIndex((t) => t.getAttribute('aria-selected') === 'true');
        return idx >= 0 ? idx : 0;
    };

    const paint = () => {
        if (!geo.slots.length) return;
        const q = clamp(sim.v / 1100, -1, 1) * (sim.dragging ? 0.5 : 1) * liquid;
        const mag = Math.abs(q);
        const sL = clamp(geo.S * (1 + 0.06 * mag + 0.4 * q), geo.S * 0.55, geo.S * 2.1);
        const sR = clamp(geo.S * (1 + 0.06 * mag - 0.4 * q), geo.S * 0.55, geo.S * 2.1);
        path.setAttribute('d', socketPath(geo, sim.x, geo.RB, sL, sR));

        const sx = 1 + 0.06 * Math.min(mag, 1);
        bead.style.transform = `translate3d(${sim.x.toFixed(2)}px,0,0) scale(${sx.toFixed(3)},${(1 / sx).toFixed(3)})`;

        tabs.forEach((tab, i) => {
            const dx = Math.abs(sim.x - geo.slots[i]);
            tab.style.setProperty('--mn-t', smooth(clamp(1 - dx / (geo.span * 0.55), 0, 1)).toFixed(3));
        });
    };

    const loop = (now) => {
        sim.raf = 0;
        const dt = Math.min((now - sim.last) / 1000, 1 / 30);
        sim.last = now;
        const K = sim.dragging ? 900 : stiffness;
        const C = 2 * Math.sqrt(K);
        let step = dt;
        while (step > 0) {
            const h = Math.min(step, 1 / 240);
            sim.v += (-K * (sim.x - sim.target) - C * sim.v) * h;
            sim.x += sim.v * h;
            step -= h;
        }
        if (Math.abs(sim.x - sim.target) > 0.05 || Math.abs(sim.v) > 0.6 || sim.dragging) {
            paint();
            sim.raf = requestAnimationFrame(loop);
        } else {
            sim.x = sim.target;
            sim.v = 0;
            paint();
        }
    };

    const run = () => {
        if (sim.raf) return;
        sim.last = performance.now();
        sim.raf = requestAnimationFrame(loop);
    };

    const jumpTo = (to, animate) => {
        sim.target = to;
        if (!animate || (prefersReduced() && !sim.dragging)) {
            sim.x = to;
            sim.v = 0;
            paint();
            return;
        }
        run();
    };

    const measure = () => {
        const rect = dock.getBoundingClientRect();
        const W = Math.round(rect.width);
        const H = Math.round(rect.height);
        if (W < 40 || H < 30) return false;

        geo.slots = tabs.map((t) => {
            const b = t.getBoundingClientRect();
            return b.left - rect.left + b.width / 2;
        });
        geo.span = geo.slots.length > 1 ? geo.slots[1] - geo.slots[0] : W;
        geo.W = W;
        geo.H = H;
        geo.R = clamp(H * 0.22, 13, 20);

        let D = Math.min(H * 0.68, geo.span * 0.72);
        const room = geo.slots[0] - geo.R - 6;
        for (let i = 0; i < 3; i++) {
            const hw = reach(D * 0.22, D / 2 + 6, 0);
            if (hw <= room) break;
            D *= room / hw;
        }
        geo.D = Math.max(Math.round(D), 32);
        geo.S = geo.D * 0.22;
        geo.RB = geo.D / 2 + 6;

        svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
        dock.style.setProperty('--mn-bead', `${geo.D}px`);
        dock.style.setProperty('--mn-rise', `${(H / 2).toFixed(1)}px`);
        dock.style.setProperty('--mn-r', `${geo.R.toFixed(1)}px`);
        return true;
    };

    let hasInitialized = false;
    const layout = () => {
        if (!measure()) return;
        const cur = activeIndex();
        let startIdx = cur;

        if (!hasInitialized) {
            hasInitialized = true;
            const stored = sessionStorage.getItem(storageKey);
            if (stored !== null) {
                const parsed = parseInt(stored, 10);
                if (!Number.isNaN(parsed) && parsed >= 0 && parsed < geo.slots.length) {
                    startIdx = parsed;
                }
                sessionStorage.removeItem(storageKey);
            }
        }

        if (sim.raf) cancelAnimationFrame(sim.raf);
        sim.raf = 0;
        sim.x = geo.slots[startIdx];
        sim.target = geo.slots[cur];
        sim.v = 0;
        paint();
        bead.style.opacity = '1';

        if (startIdx !== cur) {
            jumpTo(geo.slots[cur], true);
        }
    };

    const setActive = (idOrIndex) => {
        let nextIdx = typeof idOrIndex === 'number'
            ? clamp(idOrIndex, 0, tabs.length - 1)
            : tabs.findIndex((t) => t.dataset.meniscusId === idOrIndex);
        if (nextIdx < 0) return;

        tabs.forEach((tab, idx) => {
            const selected = idx === nextIdx;
            tab.setAttribute('aria-selected', selected ? 'true' : 'false');
            tab.tabIndex = selected ? 0 : -1;
        });

        if (geo.slots[nextIdx] !== undefined) {
            jumpTo(geo.slots[nextIdx], true);
        }
    };

    const activateTab = (idx, fromUserClick = false) => {
        const targetTab = tabs[idx];
        if (!targetTab) return;

        const prevIdx = activeIndex();
        setActive(idx);

        // Remember current slot for smooth cross-page transition on MPA links.
        sessionStorage.setItem(storageKey, String(prevIdx));

        const isSpa = targetTab.dataset.meniscusSpa === 'true';
        if (isSpa) {
            if (!fromUserClick) {
                targetTab.click();
            }
            return;
        }

        if (!fromUserClick) {
            const href = targetTab.getAttribute('href');
            if (href && window.location.href !== targetTab.href) {
                setTimeout(() => {
                    window.location.href = targetTab.href;
                }, 170);
            }
        }
    };

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', (e) => {
            if (drag.suppress) {
                e.preventDefault();
                return;
            }
            const cur = activeIndex();
            const isSpa = tab.dataset.meniscusSpa === 'true';
            sessionStorage.setItem(storageKey, String(cur));
            if (isSpa || i === cur) {
                setActive(i);
                return;
            }
            e.preventDefault();
            setActive(i);
            const dest = tab.href;
            setTimeout(() => {
                window.location.href = dest;
            }, 170);
        });
    });

    tablist?.addEventListener('keydown', (e) => {
        const cur = activeIndex();
        const stepMap = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 };
        let next = null;
        if (stepMap[e.key] !== undefined) next = (cur + stepMap[e.key] + tabs.length) % tabs.length;
        else if (e.key === 'Home') next = 0;
        else if (e.key === 'End') next = tabs.length - 1;
        if (next === null) return;
        e.preventDefault();
        tabs[next]?.focus();
        activateTab(next, false);
    });

    dock.addEventListener('pointerdown', (e) => {
        if (e.button !== 0 && e.pointerType === 'mouse') return;
        drag.pid = e.pointerId;
        drag.startX = e.clientX;
        drag.suppress = false;
    });

    dock.addEventListener('pointermove', (e) => {
        if (e.pointerId !== drag.pid || !geo.slots.length) return;
        if (!sim.dragging && Math.abs(e.clientX - drag.startX) < 7) return;
        if (!sim.dragging) {
            sim.dragging = true;
            drag.suppress = true;
            dock.dataset.dragging = '1';
            try {
                dock.setPointerCapture(drag.pid);
            } catch (_) {
                // Ignore synthetic events without capture support
            }
        }
        e.preventDefault();
        const left = dock.getBoundingClientRect().left;
        sim.target = clamp(e.clientX - left, geo.slots[0], geo.slots[geo.slots.length - 1]);
        run();
    });

    const release = (e) => {
        if (e.pointerId !== drag.pid) return;
        drag.pid = -1;
        if (!sim.dragging) return;
        sim.dragging = false;
        delete dock.dataset.dragging;

        let near = 0;
        let nd = Infinity;
        geo.slots.forEach((slot, i) => {
            const dist = Math.abs(sim.target - slot);
            if (dist < nd) {
                nd = dist;
                near = i;
            }
        });
        activateTab(near, false);
        setTimeout(() => {
            drag.suppress = false;
        }, 0);
    };

    dock.addEventListener('pointerup', release);
    dock.addEventListener('pointercancel', release);

    layout();
    if (typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(layout).observe(dock);
    }
    window.addEventListener('resize', layout);

    return { setActive, layout };
}

function initMeniscusDocks() {
    const instances = new Map();
    document.querySelectorAll('[data-meniscus-dock]').forEach((dock) => {
        const ctrl = mountMeniscusDock(dock);
        if (ctrl && dock.id) {
            instances.set(dock.id, ctrl);
        }
    });

    window.gdSyncMeniscusDocks = function (activeId) {
        instances.forEach((ctrl) => {
            if (activeId) ctrl.setActive(activeId);
            ctrl.layout();
        });
    };
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMeniscusDocks);
} else {
    initMeniscusDocks();
}
