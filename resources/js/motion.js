import { animate, inView, scroll, stagger, hover, press } from 'motion';

const EASE_OUT_EXPO = [0.22, 1, 0.36, 1];
const SPRING_SNAPPY = { type: 'spring', stiffness: 420, damping: 28 };
const SPRING_GENTLE = { type: 'spring', stiffness: 260, damping: 26 };

const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    (window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
        document.documentElement.classList.contains('aq-reduce-motion'));

function safeAnimate(target, keyframes, options = {}) {
    if (prefersReducedMotion()) return null;
    if (!target) return null;
    if (typeof target === 'string') {
        const nodes = document.querySelectorAll(target);
        if (!nodes.length) return null;
        return animate(nodes, keyframes, options);
    }
    if (NodeList.prototype.isPrototypeOf(target) || Array.isArray(target)) {
        if (!target.length) return null;
    }
    return animate(target, keyframes, options);
}

function attachSpringGestures(selector, { hoverScale = 1.015, hoverY = -2, tapScale = 0.97 } = {}) {
    if (prefersReducedMotion()) return;
    const nodes = document.querySelectorAll(selector);
    if (!nodes.length) return;

    hover(nodes, (el) => {
        animate(el, { scale: hoverScale, y: hoverY }, SPRING_SNAPPY);
        return () => animate(el, { scale: 1, y: 0 }, SPRING_SNAPPY);
    });

    press(nodes, (el) => {
        animate(el, { scale: tapScale }, SPRING_SNAPPY);
        return () => animate(el, { scale: 1 }, SPRING_SNAPPY);
    });
}

function attachPressOnly(selector, tapScale = 0.97) {
    if (prefersReducedMotion()) return;
    const nodes = document.querySelectorAll(selector);
    if (!nodes.length) return;

    press(nodes, (el) => {
        animate(el, { scale: tapScale }, SPRING_SNAPPY);
        return () => animate(el, { scale: 1 }, SPRING_SNAPPY);
    });
}

function addScrollProgressBar(color = '#1B6B2F') {
    if (prefersReducedMotion() || document.getElementById('aquaMotionProgress')) return;
    const bar = document.createElement('div');
    bar.id = 'aquaMotionProgress';
    bar.style.cssText =
        `position:fixed;top:0;left:0;right:0;height:2.5px;background:${color};` +
        'transform-origin:0% 50%;transform:scaleX(0);z-index:9999;pointer-events:none;';
    document.body.prepend(bar);
    scroll(animate(bar, { scaleX: [0, 1] }, { ease: 'linear' }));
}

/* =========================================================================
 * 1. DASHBOARD & INNER PAGES (.aq-app-shell)
 * ========================================================================= */
function initDashboardMotion() {
    if (!document.querySelector('.aq-app-shell') || prefersReducedMotion()) return;

    addScrollProgressBar('#1B6B2F');

    // Subtle topbar entrance
    safeAnimate('.aq-topbar', { opacity: [0, 1], y: [-8, 0] }, { duration: 0.4, ease: EASE_OUT_EXPO });

    // Stagger top-level sections inside <main>
    const main = document.querySelector('.aq-main-shell main');
    if (main) {
        const blocks = main.querySelectorAll(
            ':scope > div > div > section, :scope > div > div > div:not([id*="Modal"]):not(.fixed), .aq-profile-intro, .aq-profile-summary, .aq-profile-section'
        );

        blocks.forEach((el, idx) => {
            if (el.classList.contains('hidden') || el.style.display === 'none') return;
            if (idx < 3) {
                safeAnimate(
                    el,
                    { opacity: [0, 1], y: [18, 0] },
                    { delay: idx * 0.065, duration: 0.5, ease: EASE_OUT_EXPO }
                );
            } else {
                inView(
                    el,
                    () => {
                        safeAnimate(
                            el,
                            { opacity: [0, 1], y: [20, 0] },
                            { duration: 0.5, ease: EASE_OUT_EXPO }
                        );
                    },
                    { amount: 0.12 }
                );
            }
        });
    }

    // Spring micro-interactions
    attachSpringGestures('article[id^="dashboard-device-card-"]', { hoverScale: 1.01, hoverY: -3, tapScale: 0.99 });
    attachPressOnly('.aq-sidebar__cta, .aq-sidebar__link, button[type="submit"]', 0.97);
}

/* =========================================================================
 * 2. GLASSY ADMIN WORKSPACE (#gdAdminApp)
 * ========================================================================= */
function animateAdminView(scopeEl) {
    if (prefersReducedMotion()) return;
    const root = scopeEl || document.getElementById('gdStageScroll');
    if (!root) return;

    const visibleItems = Array.from(root.querySelectorAll('.gd-panel, .gd-metric, .gd-summary')).filter(
        (el) => el.offsetParent !== null
    );
    if (visibleItems.length) {
        safeAnimate(
            visibleItems,
            { opacity: [0, 1], y: [16, 0] },
            { delay: stagger(0.04), duration: 0.45, ease: EASE_OUT_EXPO }
        );
    }

    const bars = Array.from(root.querySelectorAll('.gd-stack-bar')).filter((el) => el.offsetParent !== null);
    if (bars.length) {
        safeAnimate(bars, { scaleY: [0, 1] }, { delay: stagger(0.035), duration: 0.48, ease: EASE_OUT_EXPO });
    }

    const fills = Array.from(root.querySelectorAll('.gd-fill')).filter((el) => el.offsetParent !== null);
    if (fills.length) {
        safeAnimate(fills, { scaleX: [0, 1] }, { delay: stagger(0.05), duration: 0.55, ease: EASE_OUT_EXPO });
    }
}

function initAdminGlassyMotion() {
    if (!document.getElementById('gdAdminApp') || prefersReducedMotion()) return;

    safeAnimate('.gd-top', { opacity: [0, 1], y: [-14, 0] }, { duration: 0.5, ease: EASE_OUT_EXPO });
    safeAnimate('.gd-stage', { opacity: [0, 1], scale: [0.985, 1] }, { delay: 0.06, duration: 0.52, ease: EASE_OUT_EXPO });
    safeAnimate('.gd-dock-bottom', { opacity: [0, 1], y: [14, 0] }, { delay: 0.16, duration: 0.45, ease: EASE_OUT_EXPO });

    setTimeout(() => animateAdminView(), 90);

    attachPressOnly('.gd-primary, .gd-secondary, .gd-danger-btn, .gd-icon-button, .gd-work-item', 0.96);
}

/* =========================================================================
 * 3. AUTH PAGES (.lg-shell)
 * ========================================================================= */
function initAuthMotion() {
    if (!document.querySelector('.lg-shell') || prefersReducedMotion()) return;

    safeAnimate('.lg-visual', { opacity: [0, 1], scale: [0.975, 1] }, { duration: 0.65, ease: EASE_OUT_EXPO });
    safeAnimate('.lg-visual-copy', { opacity: [0, 1], y: [20, 0] }, { delay: 0.18, duration: 0.6, ease: EASE_OUT_EXPO });

    const formItems = document.querySelectorAll(
        '.lg-form-wrap > .lg-title, .lg-form-wrap > .lg-subtitle, .lg-form-wrap .lg-status, .lg-form-wrap .lg-field, .lg-form-wrap .lg-remember-row, .lg-form-wrap .lg-submit, .lg-form-wrap .lg-divider, .lg-form-wrap .lg-secondary-links, .lg-form-wrap .lg-footer-note'
    );
    if (formItems.length) {
        safeAnimate(
            formItems,
            { opacity: [0, 1], y: [14, 0] },
            { delay: stagger(0.05), duration: 0.45, ease: EASE_OUT_EXPO }
        );
    }

    attachPressOnly('.lg-submit, .lg-ghost-btn', 0.97);
}

/* =========================================================================
 * 4. LANDING PAGE (welcome.blade.php)
 * ========================================================================= */
function initLandingMotion() {
    if (!document.querySelector('.hero') || prefersReducedMotion()) return;

    addScrollProgressBar('#0AB600');

    safeAnimate('.nav', { y: [-20, 0], opacity: [0, 1] }, { duration: 0.55, ease: EASE_OUT_EXPO });
    safeAnimate('.hero__title', { opacity: [0, 1], y: [30, 0] }, { duration: 0.8, ease: EASE_OUT_EXPO });
    safeAnimate('.hero__text', { opacity: [0, 1], y: [22, 0] }, { delay: 0.14, duration: 0.78, ease: EASE_OUT_EXPO });
    safeAnimate('.hero__actions', { opacity: [0, 1], y: [18, 0] }, { delay: 0.26, duration: 0.75, ease: EASE_OUT_EXPO });
    safeAnimate('.hero__visual', { opacity: [0, 1], scale: [0.94, 1], y: [24, 0] }, { delay: 0.2, duration: 0.85, ease: EASE_OUT_EXPO });

    const liveCard = document.getElementById('liveCard');
    if (liveCard) {
        animate(liveCard, { y: [0, -8, 0] }, { duration: 4.8, repeat: Infinity, ease: 'easeInOut' });
    }

    const revealSection = (sectionSel, itemsSel, staggerStep = 0.09) => {
        const sec = document.querySelector(sectionSel);
        if (!sec) return;
        inView(
            sec,
            () => {
                safeAnimate(`${sectionSel} .section__title`, { opacity: [0, 1], y: [24, 0] }, { duration: 0.55, ease: EASE_OUT_EXPO });
                safeAnimate(
                    itemsSel,
                    { opacity: [0, 1], y: [30, 0], scale: [0.96, 1] },
                    { delay: stagger(staggerStep), duration: 0.62, ease: EASE_OUT_EXPO }
                );
            },
            { amount: 0.18 }
        );
    };

    revealSection('#impact', '.stats__grid .stat', 0.1);
    revealSection('#about', '.pillars__grid .pillar', 0.09);
    revealSection('#team', '.team__grid .member', 0.055);
    revealSection('#partners', '.partners__grid .partner', 0.09);

    const footer = document.querySelector('.footer');
    if (footer) {
        inView(
            footer,
            () => {
                safeAnimate(
                    '.footer__col',
                    { opacity: [0, 1], y: [22, 0] },
                    { delay: stagger(0.08), duration: 0.55, ease: EASE_OUT_EXPO }
                );
            },
            { amount: 0.1 }
        );
    }

    attachSpringGestures('.stat, .pillar, .member', { hoverScale: 1.025, hoverY: -4, tapScale: 0.99 });
    attachSpringGestures('.btn--primary', { hoverScale: 1.03, hoverY: -1, tapScale: 0.97 });
}

/* =========================================================================
 * BOOTSTRAP ALL MOTION CONTROLLERS
 * ========================================================================= */
window.FramerMotion = { animate, inView, scroll, stagger, hover, press };
window.AquaMotion = {
    animateAdminView,
    spring: SPRING_GENTLE,
};

document.addEventListener('DOMContentLoaded', () => {
    initLandingMotion();
    initDashboardMotion();
    initAdminGlassyMotion();
    initAuthMotion();
});
