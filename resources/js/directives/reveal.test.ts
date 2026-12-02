import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { reveal } from './reveal';

interface FakeWindow {
    innerHeight: number;
    IntersectionObserver?:
        | ((
              callback: (entries: Array<{ isIntersecting: boolean }>) => void,
              options: unknown,
          ) => {
              observe(target: unknown): void;
              disconnect(): void;
          })
        | undefined;
    matchMedia: (query: string) => { matches: boolean };
    setTimeout: typeof globalThis.setTimeout;
    clearTimeout: typeof globalThis.clearTimeout;
}

type ClassList = {
    set: Set<string>;
    has(name: string): boolean;
    add(...names: string[]): void;
    remove(...names: string[]): void;
};

type DirectiveHooks = {
    mounted: (el: HTMLElement) => void;
    unmounted: (el: HTMLElement) => void;
};

const directive = reveal as unknown as DirectiveHooks;

let fakeWindow: FakeWindow;
let observerCallbacks: Array<
    (entries: Array<{ isIntersecting: boolean }>) => void
>;
let disconnectSpies: ReturnType<typeof vi.fn>[];
let reducedMotion = false;

function makeElement(top: number): { el: HTMLElement; classes: ClassList } {
    const classes: ClassList = {
        set: new Set(),
        has(name: string) {
            return this.set.has(name);
        },
        add(...names: string[]) {
            names.forEach((n) => this.set.add(n));
        },
        remove(...names: string[]) {
            names.forEach((n) => this.set.delete(n));
        },
    };

    const el = {
        getBoundingClientRect: () => ({ top }),
        classList: classes,
        dataset: {},
    } as unknown as HTMLElement;

    return { el, classes };
}

beforeEach(() => {
    vi.useFakeTimers();
    reducedMotion = false;
    observerCallbacks = [];
    disconnectSpies = [];

    fakeWindow = {
        innerHeight: 800,
        matchMedia: (query: string) => ({
            matches: query.includes('prefers-reduced-motion') && reducedMotion,
        }),
        setTimeout,
        clearTimeout,
        IntersectionObserver: function (
            this: unknown,
            callback: (entries: Array<{ isIntersecting: boolean }>) => void,
            options: unknown,
        ) {
            expect(options).toEqual({
                threshold: 0,
                rootMargin: '0px 0px -10% 0px',
            });
            observerCallbacks.push(callback);

            const disconnect = vi.fn();
            disconnectSpies.push(disconnect);

            return { observe: vi.fn(), disconnect };
        } as unknown as NonNullable<FakeWindow['IntersectionObserver']>,
    };

    vi.stubGlobal('window', fakeWindow);
});

afterEach(() => {
    vi.unstubAllGlobals();
    vi.useRealTimers();
});

describe('reveal directive', () => {
    it('does nothing when reduced motion is preferred', () => {
        reducedMotion = true;

        const { el, classes } = makeElement(2000);

        directive.mounted(el);

        expect(classes.set.size).toBe(0);
    });

    it('does nothing when IntersectionObserver is unavailable', () => {
        fakeWindow.IntersectionObserver = undefined;

        const { el, classes } = makeElement(2000);

        directive.mounted(el);

        expect(classes.set.size).toBe(0);
    });

    it('never hides elements already inside the viewport at mount', () => {
        const { el, classes } = makeElement(300);

        directive.mounted(el);

        expect(classes.set.size).toBe(0);
    });

    it('hides below-viewport elements and reveals them when they intersect', () => {
        const { el, classes } = makeElement(1200);

        directive.mounted(el);

        expect(classes.has('reveal-hidden')).toBe(true);
        expect(classes.has('reveal-in')).toBe(true);

        observerCallbacks[0]([{ isIntersecting: true }]);

        expect(classes.has('reveal-hidden')).toBe(false);
        expect(disconnectSpies[0]).toHaveBeenCalledTimes(1);
    });

    it('reveals via the 2 second failsafe when the observer never fires', () => {
        const { el, classes } = makeElement(1200);

        directive.mounted(el);

        expect(classes.has('reveal-hidden')).toBe(true);

        vi.advanceTimersByTime(2000);

        expect(classes.has('reveal-hidden')).toBe(false);
        expect(disconnectSpies[0]).toHaveBeenCalledTimes(1);
    });
});
