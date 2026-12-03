import { parseDate, type CalendarDate } from '@internationalized/date';
import type { Locale } from '@/lib/locale';

export type UnavailableNight = {
    night: string;
    reason: string | null;
};

export type StayWindow = {
    today: string;
    minStay: number;
    maxStay: number | null;
    unavailable: UnavailableNight[];
};

export type StaySelection = { checkIn: string | null; checkOut: string | null };

export type StayValidation =
    | { ok: true; nights: number }
    | {
          ok: false;
          error:
              | 'past_date'
              | 'incomplete'
              | 'min_stay'
              | 'max_stay'
              | 'unavailable_night';
      };

const MAX_WINDOW_NIGHTS = 366;

export function parseIsoDate(value: string): CalendarDate {
    return parseDate(value);
}

function countNights(checkIn: CalendarDate, checkOut: CalendarDate): number {
    let nights = 0;

    for (
        let day = checkIn;
        day.compare(checkOut) < 0;
        day = day.add({ days: 1 })
    ) {
        nights++;
    }

    return nights;
}

export function validateStay(
    selection: StaySelection,
    window: StayWindow,
): StayValidation {
    if (selection.checkIn === null || selection.checkOut === null) {
        return { ok: false, error: 'incomplete' };
    }

    const checkIn = parseIsoDate(selection.checkIn);
    const checkOut = parseIsoDate(selection.checkOut);
    const today = parseIsoDate(window.today);
    const nights = countNights(checkIn, checkOut);

    if (checkIn.compare(today) < 0) {
        return { ok: false, error: 'past_date' };
    }

    if (nights < 1) {
        return { ok: false, error: 'incomplete' };
    }

    if (nights < window.minStay) {
        return { ok: false, error: 'min_stay' };
    }

    if (window.maxStay !== null && nights > window.maxStay) {
        return { ok: false, error: 'max_stay' };
    }

    if (nights > MAX_WINDOW_NIGHTS) {
        return { ok: false, error: 'max_stay' };
    }

    const unavailable = new Set(window.unavailable.map((night) => night.night));

    for (
        let day = checkIn;
        day.compare(checkOut) < 0;
        day = day.add({ days: 1 })
    ) {
        if (unavailable.has(day.toString())) {
            return { ok: false, error: 'unavailable_night' };
        }
    }

    return { ok: true, nights };
}

/**
 * Normalizes a WhatsApp number: digits only, local 08… prefixes become 62….
 */
export function whatsappNumber(raw: string): string {
    let digits = raw.replace(/\D/g, '');

    if (digits.startsWith('0')) {
        digits = `62${digits.slice(1)}`;
    }

    return digits;
}

export type WhatsAppBooking = {
    unitName: string;
    dates: string | null;
    guests: string | null;
    locale: Locale;
};

/**
 * Fills the admin template ({{unit}}, {{dates}}, {{guests}}) and drops any
 * line whose placeholder value is empty, so blanks never reach the guest.
 */
export function whatsappMessage(
    template: string,
    booking: WhatsAppBooking,
    formatter: (dates: string) => string = (dates) => dates,
): string {
    const replacements: Record<string, string> = {
        unit: booking.unitName,
        dates: booking.dates === null ? '' : formatter(booking.dates),
        guests: booking.guests ?? '',
    };

    return template
        .split('\n')
        .filter(
            (line) =>
                !/\{\{\s*(unit|dates|guests)\s*\}\}/.test(line) ||
                replacements[
                    line.match(/\{\{\s*(unit|dates|guests)\s*\}\}/)?.[1] ??
                        'unit'
                ] !== '',
        )
        .map((line) =>
            line.replace(
                /\{\{\s*(unit|dates|guests)\s*\}\}/g,
                (_, key: string) => replacements[key],
            ),
        )
        .join('\n')
        .trim();
}

export function whatsappLink(rawNumber: string, message: string): string {
    const digits = whatsappNumber(rawNumber);

    if (digits === '') {
        return '';
    }

    return `https://wa.me/${digits}?text=${encodeURIComponent(message)}`;
}
