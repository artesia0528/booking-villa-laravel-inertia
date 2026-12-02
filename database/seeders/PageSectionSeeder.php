<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PageSectionType;
use App\Models\PageSection;
use App\Support\MediaConversions;
use Illuminate\Database\Seeder;
use Throwable;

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
                'sort_order' => 10,
            ],
            [
                'page' => 'home',
                'key' => 'intro',
                'type' => PageSectionType::ImageText,
                'content' => [
                    'id' => ['title' => 'Ruang untuk beristirahat', 'body' => 'Temukan ruang untuk menikmati waktu dengan ritme yang lebih tenang.'],
                    'en' => ['title' => 'Room to unwind', 'body' => 'Find space to enjoy your time at a gentler pace.'],
                ],
                'settings' => ['image_position' => 'right'],
                'sort_order' => 20,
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
                'sort_order' => 30,
            ],
            [
                'page' => 'home',
                'key' => 'experience',
                'type' => PageSectionType::Cards,
                'content' => [
                    'id' => [
                        'title' => 'Pengalaman menginap',
                        'subtitle' => 'Kenali hal-hal yang dapat Anda temukan selama menginap.',
                        'card_1_title' => 'Ruang berkumpul',
                        'card_1_body' => 'Ruang untuk menikmati waktu bersama.',
                        'card_2_title' => 'Suasana sekitar',
                        'card_2_body' => 'Lihat lebih dekat suasana di sekitar properti.',
                        'card_3_title' => 'Ritme yang tenang',
                        'card_3_body' => 'Sisihkan waktu untuk beristirahat.',
                        'card_4_title' => 'Pilihan aktivitas',
                        'card_4_body' => 'Jelajahi galeri untuk melihat foto lainnya.',
                    ],
                    'en' => [
                        'title' => 'The stay experience',
                        'subtitle' => 'A few things to explore during your stay.',
                        'card_1_title' => 'Shared spaces',
                        'card_1_body' => 'Space to enjoy time together.',
                        'card_2_title' => 'The surroundings',
                        'card_2_body' => 'Take a closer look at the property surroundings.',
                        'card_3_title' => 'A slower pace',
                        'card_3_body' => 'Set aside time to rest.',
                        'card_4_title' => 'Places to explore',
                        'card_4_body' => 'Visit the gallery to see more photos.',
                    ],
                ],
                'settings' => [
                    'card_2_target' => 'story',
                    'card_4_target' => 'gallery',
                ],
                'sort_order' => 40,
            ],
            [
                'page' => 'home',
                'key' => 'gallery',
                'type' => PageSectionType::Gallery,
                'content' => [
                    'id' => ['title' => 'Sekilas ruang dan suasana', 'subtitle' => 'Beberapa foto dari area properti.'],
                    'en' => ['title' => 'A glimpse of the spaces', 'subtitle' => 'A few photos from around the property.'],
                ],
                'settings' => ['limit' => 6],
                'sort_order' => 50,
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
                'sort_order' => 60,
            ],
            [
                'page' => 'home',
                'key' => 'closing',
                'type' => PageSectionType::Cta,
                'content' => [
                    'id' => ['title' => 'Rencanakan waktu Anda', 'subtitle' => 'Lihat pilihan tempat menginap yang tersedia.', 'cta_label' => 'Lihat villa'],
                    'en' => ['title' => 'Plan your stay', 'subtitle' => 'Explore the available places to stay.', 'cta_label' => 'Explore villas'],
                ],
                'settings' => [],
                'sort_order' => 70,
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
                'sort_order' => 10,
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
                'sort_order' => 10,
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
                'sort_order' => 10,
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
                'sort_order' => 10,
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
                'sort_order' => 10,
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
                'sort_order' => 20,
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
                'sort_order' => 30,
            ],
        ];

        foreach ($sections as $section) {
            $pageSection = PageSection::firstOrCreate([
                'page' => $section['page'],
                'key' => $section['key'],
            ], [
                ...$section,
                'is_active' => true,
            ]);

            if ($pageSection->wasRecentlyCreated
                && $section['page'] === 'home'
                && $section['key'] === 'hero') {
                $this->attachPlaceholder($pageSection, 'background', 'villa-pantai.jpg');
            }

            if ($pageSection->wasRecentlyCreated
                && $section['page'] === 'home'
                && $section['key'] === 'intro') {
                $this->attachPlaceholder($pageSection, 'images', 'kamar-taman.jpg');
            }
        }
    }

    private function attachPlaceholder(PageSection $section, string $collection, string $filename): void
    {
        $placeholder = __DIR__.'/placeholders/'.$filename;

        if (! is_file($placeholder)) {
            return;
        }

        MediaConversions::withoutQueue(function () use ($section, $collection, $placeholder): void {
            try {
                $section->addMedia($placeholder)
                    ->preservingOriginal()
                    ->toMediaCollection($collection);
            } catch (Throwable $exception) {
                $this->command?->warn('Section placeholder conversions failed: '.$exception->getMessage());
            }
        });
    }
}
