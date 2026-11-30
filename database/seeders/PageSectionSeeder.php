<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PageSectionType;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = [
            [
                'page' => 'home',
                'key' => 'hero',
                'type' => PageSectionType::Hero,
                'content' => [
                    'id' => ['eyebrow' => 'Pantai Sari Retreat', 'title' => 'Menginap lebih dekat dengan laut', 'subtitle' => 'Villa tropis dengan ruang untuk berhenti sejenak.', 'cta_label' => 'Lihat villa'],
                    'en' => ['eyebrow' => 'Pantai Sari Retreat', 'title' => 'Stay closer to the sea', 'subtitle' => 'A tropical villa with room to pause.', 'cta_label' => 'Explore villas'],
                ],
                'settings' => ['overlay' => 0.45, 'cta_route' => 'villas.index'],
                'sort_order' => 1,
            ],
            [
                'page' => 'home',
                'key' => 'featured',
                'type' => PageSectionType::FeaturedVillas,
                'content' => [
                    'id' => ['title' => 'Pilihan kami', 'subtitle' => 'Tiga tempat dengan karakter berbeda.'],
                    'en' => ['title' => 'Our picks', 'subtitle' => 'Three places with distinct characters.'],
                ],
                'settings' => ['source' => 'featured', 'limit' => 3],
                'sort_order' => 2,
            ],
            [
                'page' => 'home',
                'key' => 'testimonials',
                'type' => PageSectionType::Testimonials,
                'content' => [
                    'id' => ['title' => 'Cerita tamu', 'subtitle' => 'Kata mereka setelah menginap.'],
                    'en' => ['title' => 'Guest stories', 'subtitle' => 'What they said after staying.'],
                ],
                'settings' => ['source' => 'featured', 'limit' => 3],
                'sort_order' => 3,
            ],
            [
                'page' => 'about',
                'key' => 'intro',
                'type' => PageSectionType::ImageText,
                'content' => [
                    'id' => ['title' => 'Kami merawat ruangnya', 'body' => 'Setiap sudut dirancang untuk mengembalikan ritme yang pelan.'],
                    'en' => ['title' => 'We care for the space', 'body' => 'Every corner is designed to restore a slower rhythm.'],
                ],
                'settings' => ['image_position' => 'right'],
                'sort_order' => 1,
            ],
            [
                'page' => 'facilities',
                'key' => 'intro',
                'type' => PageSectionType::Text,
                'content' => [
                    'id' => ['title' => 'Fasilitas dan tambahan', 'body' => 'Semua yang Anda butuhkan tersedia, dengan pilihan tambahan sesuai rencana.'],
                    'en' => ['title' => 'Facilities and add-ons', 'body' => 'Everything you need is here, with add-ons to match your plans.'],
                ],
                'settings' => [],
                'sort_order' => 1,
            ],
            [
                'page' => 'faq',
                'key' => 'intro',
                'type' => PageSectionType::FaqList,
                'content' => [
                    'id' => ['title' => 'Pertanyaan umum', 'subtitle' => 'Jawaban singkat sebelum Anda memesan.'],
                    'en' => ['title' => 'Frequently asked questions', 'subtitle' => 'Short answers before you book.'],
                ],
                'settings' => [],
                'sort_order' => 1,
            ],
            [
                'page' => 'gallery',
                'key' => 'intro',
                'type' => PageSectionType::Gallery,
                'content' => [
                    'id' => ['title' => 'Galeri', 'subtitle' => 'Potret ruang dan sekitarnya.'],
                    'en' => ['title' => 'Gallery', 'subtitle' => 'Frames of the space and its surroundings.'],
                ],
                'settings' => ['limit' => 6],
                'sort_order' => 1,
            ],
            [
                'page' => 'contact',
                'key' => 'intro',
                'type' => PageSectionType::Text,
                'content' => [
                    'id' => ['title' => 'Hubungi kami', 'body' => 'Tanyakan tanggal, harga, atau kebutuhan khusus Anda.'],
                    'en' => ['title' => 'Contact us', 'body' => 'Ask about dates, rates, or any special request.'],
                ],
                'settings' => [],
                'sort_order' => 1,
            ],
            [
                'page' => 'legal-terms',
                'key' => 'terms',
                'type' => PageSectionType::Text,
                'content' => [
                    'id' => ['title' => 'Syarat dan Ketentuan', 'body' => 'Syarat dan ketentuan berlaku untuk setiap pemesanan.'],
                    'en' => ['title' => 'Terms and Conditions', 'body' => 'Terms and conditions apply to every booking.'],
                ],
                'settings' => [],
                'sort_order' => 1,
            ],
            [
                'page' => 'legal-privacy',
                'key' => 'privacy',
                'type' => PageSectionType::Text,
                'content' => [
                    'id' => ['title' => 'Kebijakan Privasi', 'body' => 'Data tamu hanya digunakan untuk keperluan pemesanan.'],
                    'en' => ['title' => 'Privacy Policy', 'body' => 'Guest data is used only for booking purposes.'],
                ],
                'settings' => [],
                'sort_order' => 2,
            ],
            [
                'page' => 'legal-cancellation',
                'key' => 'cancellation',
                'type' => PageSectionType::Text,
                'content' => [
                    'id' => ['title' => 'Kebijakan Pembatalan', 'body' => 'Pembatalan mengikuti kebijakan yang berlaku.'],
                    'en' => ['title' => 'Cancellation Policy', 'body' => 'Cancellations follow the applicable policy.'],
                ],
                'settings' => [],
                'sort_order' => 3,
            ],
        ];

        foreach ($sections as $section) {
            PageSection::firstOrCreate([
                'page' => $section['page'],
                'key' => $section['key'],
            ], [
                ...$section,
                'is_active' => true,
            ]);
        }
    }
}
