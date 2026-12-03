export type PublicImage = {
    original: string;
    sources: Record<string, string>;
    width: number;
    height: number;
    alt: { id: string; en: string };
};

export type PublicSection = {
    key: string;
    type: string;
    content: Record<string, string>;
    settings: Record<string, unknown>;
    image: PublicImage;
};

export type PublicVilla = {
    slug: string;
    name: string;
    summary: string;
    base_price: number;
    bedrooms: number;
    max_guests: number;
    allow_web_booking: boolean;
    cover: PublicImage;
};

export type PublicUnavailableNight = {
    night: string;
    reason: string | null;
};

export type PublicQuote = {
    subtotal: number;
    extraGuestTotal: number;
    cleaningFee: number;
    addonsTotal: number;
    discount: number;
    total: number;
    nightly: { night: string; day_type: string; rate: number; total: number }[];
};

export type PublicTestimonial = {
    name: string;
    role: string;
    quote: string;
    rating: number;
    photo: PublicImage;
};

export type PublicGalleryImage = {
    image: PublicImage;
};

export type PublicSite = {
    name: string;
    tagline: string;
    phone: string;
    email: string;
    address: string;
    og_image: PublicImage;
};

export type PublicSettings = {
    whatsapp_number: string;
    whatsapp_message: string;
    badge_savings: string;
    instagram_url: string;
    facebook_url: string;
    tiktok_url: string;
};

export type PublicNavigation = {
    pages: { key: string; href: string }[];
    anchors: { villas: boolean };
    cta_href: string | null;
};
