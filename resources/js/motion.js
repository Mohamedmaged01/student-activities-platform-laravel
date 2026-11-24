/**
 * Client half of the framer-motion replacement (see app/Support/Motion.php).
 *
 * framer-motion semantics reproduced here:
 *  - a `transition` with a `duration` is a tween with the default "easeInOut" curve;
 *  - without a duration, opacity is a 0.3s tween and x/y/scale use an under-damped spring,
 *    approximated with an overshooting cubic-bezier.
 */
export const EASE_IN_OUT = 'cubic-bezier(0.42, 0, 0.58, 1)';
const OPACITY_DEFAULT = 'cubic-bezier(0.25, 0.1, 0.35, 1)';
const SPRING = 'cubic-bezier(0.34, 1.3, 0.64, 1)';
const SPRING_DURATION = 0.55;

/** Animates an element from its current inline initial state to opacity 1 / transform none. */
export function animateIn(el, { duration = null, delay = 0 } = {}) {
    const opacityTransition = duration != null
        ? `opacity ${duration}s ${EASE_IN_OUT} ${delay}s`
        : `opacity 0.3s ${OPACITY_DEFAULT} ${delay}s`;
    const transformTransition = duration != null
        ? `transform ${duration}s ${EASE_IN_OUT} ${delay}s`
        : `transform ${SPRING_DURATION}s ${SPRING} ${delay}s`;

    el.style.transition = `${opacityTransition}, ${transformTransition}`;
    void el.offsetWidth; // commit the initial state before transitioning
    el.style.opacity = '1';
    el.style.transform = 'none';

    const total = ((duration ?? SPRING_DURATION) + delay) * 1000 + 60;
    clearTimeout(el.__motionTimer);
    el.__motionTimer = setTimeout(() => {
        el.style.transition = '';
        el.style.opacity = '';
        el.style.transform = '';
    }, total);
}

/** Puts an element back into an initial state without transition (used before re-entering). */
export function setInitial(el, { opacity = 0, x = 0, y = 0, scale = 1 } = {}) {
    clearTimeout(el.__motionTimer);
    const parts = [];
    if (x) parts.push(`translateX(${x}px)`);
    if (y) parts.push(`translateY(${y}px)`);
    if (scale !== 1) parts.push(`scale(${scale})`);
    el.style.transition = 'none';
    el.style.opacity = String(opacity);
    el.style.transform = parts.length ? parts.join(' ') : 'none';
}

function start(el) {
    let cfg = {};
    try {
        cfg = JSON.parse(el.dataset.motion || '{}');
    } catch {
        cfg = {};
    }
    el.removeAttribute('data-motion');

    if (!cfg.inView) {
        requestAnimationFrame(() => animateIn(el, cfg));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                observer.disconnect();
                animateIn(el, cfg);
            }
        }
    }, { threshold: cfg.amount ?? 0 });
    observer.observe(el);
}

export function initMotion(root = document) {
    root.querySelectorAll('[data-motion]').forEach(start);
}
