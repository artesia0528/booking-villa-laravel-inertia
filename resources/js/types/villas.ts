import type { PublicImage } from "@/types/public";

export type PublicVillaCard = {
    slug: string;
    name: string;
    type: "villa" | "room" | "bungalow";
    summary: string;
    bedrooms: number;
    bathrooms: number;
    max_guests: number;
    starting_price: number;
    starting_price_is_base: boolean;
    cover: PublicImage;
};

export type PublicVillaDetail = {
    slug: string;
    name: string;
    type: "villa" | "room" | "bungalow";
    summary: string;
    description_html: string;
    base_price: number;
    bedrooms: number;
    bathrooms: number;
    max_guests: number;
    base_guests: number;
    extra_guest_fee: number;
    cleaning_fee: number;
    min_stay: number;
    max_stay: number | null;
    check_in_time: string | null;
    check_out_time: string | null;
    allow_web_booking: boolean;
    allow_whatsapp: boolean;
    external: { platform: string; url: string } | null;
    cover: PublicImage;
    location: {
        address: string;
        city: string;
        lat: number | null;
        lng: number | null;
    } | null;
};

export type PublicGalleryImage = { image: PublicImage };
export type PublicAmenity = { icon: string | null; name: string };
export type PublicRoom = { name: string; bed_type: string | null };

export type PublicFilters = {
    type?: string;
    guests?: number;
    price_min?: number;
    price_max?: number;
};
