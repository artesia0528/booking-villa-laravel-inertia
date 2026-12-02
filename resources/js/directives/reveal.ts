import type { Directive } from 'vue';

const prefersReducedMotion = (): boolean =>
    typeof window !== 'undefined' &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export const reveal: Directive<HTMLElement> = {
    getSSRProps: () => ({}),
    mounted(el) {
        const observerConstructor =
            'IntersectionObserver' in window
                ? (
                      window as unknown as {
                          IntersectionObserver: typeof IntersectionObserver;
                      }
                  ).IntersectionObserver
                : undefined;

        if (prefersReducedMotion() || !observerConstructor) {
            return;
        }

        const rect = el.getBoundingClientRect();

        // Elements already visible at mount must never be hidden — otherwise
        // the user sees a blank flash instead of an entrance animation.
        if (rect.top < window.innerHeight) {
            return;
        }

        el.classList.add('reveal-hidden', 'reveal-in');

        const observer = new observerConstructor(
            (entries) => {
                if (entries.some((entry) => entry.isIntersecting)) {
                    el.classList.remove('reveal-hidden');
                    observer.disconnect();
                }
            },
            { threshold: 0, rootMargin: '0px 0px -10% 0px' },
        );

        // Failsafe: never leave content hidden if the observer never fires.
        const failsafe = window.setTimeout(() => {
            el.classList.remove('reveal-hidden');
            observer.disconnect();
        }, 2000);

        observer.observe(el);
        el.dataset.revealFailsafe = String(failsafe);
    },
    unmounted(el) {
        const failsafe = Number(el.dataset.revealFailsafe);

        if (Number.isFinite(failsafe) && failsafe > 0) {
            window.clearTimeout(failsafe);
            delete el.dataset.revealFailsafe;
        }
    },
};
