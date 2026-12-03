import { describe, expect, it } from 'vitest';
import {
    validateStay,
    whatsappLink,
    whatsappMessage,
    whatsappNumber,
    type StayWindow,
} from './booking';

const window: StayWindow = {
    today: '2026-12-01',
    minStay: 2,
    maxStay: 5,
    unavailable: [
        { night: '2026-12-10', reason: 'blocked_date' },
        { night: '2026-12-11', reason: 'fully_booked' },
    ],
};

describe('validateStay', () => {
    it('accepts a valid range whose nights are free', () => {
        expect(
            validateStay(
                { checkIn: '2026-12-02', checkOut: '2026-12-04' },
                window,
            ),
        ).toEqual({ ok: true, nights: 2 });
    });

    it('allows check-out on a night that is itself unavailable when min stay is met', () => {
        const relaxed: StayWindow = { ...window, minStay: 1 };

        expect(
            validateStay(
                { checkIn: '2026-12-09', checkOut: '2026-12-10' },
                relaxed,
            ),
        ).toEqual({ ok: true, nights: 1 });
        expect(
            validateStay(
                { checkIn: '2026-12-09', checkOut: '2026-12-11' },
                relaxed,
            ),
        ).toEqual({
            ok: false,
            error: 'unavailable_night',
        });
    });

    it('rejects ranges that cross an unavailable night', () => {
        expect(
            validateStay(
                { checkIn: '2026-12-09', checkOut: '2026-12-12' },
                window,
            ),
        ).toEqual({
            ok: false,
            error: 'unavailable_night',
        });
    });

    it('enforces min and max stay', () => {
        expect(
            validateStay(
                { checkIn: '2026-12-02', checkOut: '2026-12-03' },
                window,
            ).ok,
        ).toBeFalsy();
        expect(
            validateStay(
                { checkIn: '2026-12-02', checkOut: '2026-12-09' },
                window,
            ).ok,
        ).toBeFalsy();
    });

    it('rejects past dates', () => {
        expect(
            validateStay(
                { checkIn: '2026-11-30', checkOut: '2026-12-03' },
                window,
            ),
        ).toEqual({
            ok: false,
            error: 'past_date',
        });
    });
});

describe('whatsapp helpers', () => {
    it('normalizes local prefixes to country code', () => {
        expect(whatsappNumber('0812 3456 7890')).toBe('6281234567890');
        expect(whatsappNumber('+62 812-3456-7890')).toBe('6281234567890');
        expect(whatsappNumber('6281234567890')).toBe('6281234567890');
        expect(whatsappNumber('')).toBe('');
    });

    it('builds an encoded wa.me link', () => {
        expect(whatsappLink('0812 3456 7890', 'Halo')).toBe(
            'https://wa.me/6281234567890?text=Halo',
        );
        expect(whatsappLink('0812 3456 7890', 'Halo & selamat')).toBe(
            'https://wa.me/6281234567890?text=Halo%20%26%20selamat',
        );
    });

    it('fills the template and keeps lines with values', () => {
        const template =
            'Halo, saya tertarik dengan {{unit}}\nTanggal: {{dates}}\nJumlah tamu: {{guests}}';

        expect(
            whatsappMessage(template, {
                unitName: 'Villa Pantai',
                dates: '2026-12-02 → 2026-12-04',
                guests: '2',
                locale: 'id',
            }),
        ).toBe(
            'Halo, saya tertarik dengan Villa Pantai\nTanggal: 2026-12-02 → 2026-12-04\nJumlah tamu: 2',
        );
    });

    it('drops the whole line when its placeholder is empty', () => {
        const template =
            'Halo, saya tertarik dengan {{unit}}\nTanggal: {{dates}}\nJumlah tamu: {{guests}}';

        expect(
            whatsappMessage(template, {
                unitName: 'Villa Pantai',
                dates: null,
                guests: null,
                locale: 'id',
            }),
        ).toBe('Halo, saya tertarik dengan Villa Pantai');
    });
});
