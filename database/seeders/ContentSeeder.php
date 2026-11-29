<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PageSectionType;
use App\Enums\SettingKey;
use App\Models\Faq;
use App\Models\PageSection;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedSettings();
        $this->seedPageSections();
        $this->seedTestimonials();
        $this->seedFaqs();
    }

    private function seedSettings(): void
    {
        foreach (SettingKey::cases() as $key) {
            Setting::firstOrCreate([
                'key' => $key->value,
            ], [
                'value' => $key->defaultValue(),
            ]);
        }
    }

    private function seedPageSections(): void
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
                'type' => PageSectionType::Cards,
                'content' => [
                    'id' => ['title' => 'Pilihan kami', 'subtitle' => 'Tiga tempat dengan karakter berbeda.'],
                    'en' => ['title' => 'Our picks', 'subtitle' => 'Three places with distinct characters.'],
                ],
                'settings' => ['limit' => 3],
                'sort_order' => 2,
            ],
            [
                'page' => 'home',
                'key' => 'testimonials',
                'type' => PageSectionType::Cards,
                'content' => [
                    'id' => ['title' => 'Cerita tamu', 'subtitle' => 'Kata mereka setelah menginap.'],
                    'en' => ['title' => 'Guest stories', 'subtitle' => 'What they said after staying.'],
                ],
                'settings' => ['limit' => 3],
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
                'type' => PageSectionType::Faq,
                'content' => [
                    'id' => ['title' => 'Pertanyaan umum', 'subtitle' => 'Jawaban singkat sebelum Anda memesan.'],
                    'en' => ['title' => 'Frequently asked questions', 'subtitle' => 'Short answers before you book.'],
                ],
                'settings' => [],
                'sort_order' => 1,
            ],
            [
                'page' => 'legal',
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
                'page' => 'legal',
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
                'page' => 'legal',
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

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'name' => ['id' => 'Nadia', 'en' => 'Nadia'],
                'role' => ['id' => 'Tamu Indonesia', 'en' => 'Guest from Indonesia'],
                'quote' => ['id' => 'Paginya tenang sekali. Kami betah hanya di teras.', 'en' => 'The mornings were so quiet. We happily stayed on the terrace.'],
                'rating' => 5,
            ],
            [
                'name' => ['id' => 'Daniel', 'en' => 'Daniel'],
                'role' => ['id' => 'Tamu internasional', 'en' => 'International guest'],
                'quote' => ['id' => 'Lokasinya dekat pantai, tapi terasa privat.', 'en' => 'Close to the beach, yet it felt private.'],
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::firstOrCreate([
                'quote->id' => $testimonial['quote']['id'],
            ], [
                ...$testimonial,
                'is_active' => true,
                'sort_order' => 1,
            ]);
        }
    }

    private function seedFaqs(): void
    {
        $faqs = [
            [
                'question' => ['id' => 'Jam berapa check-in?', 'en' => 'What time is check-in?'],
                'answer' => ['id' => 'Check-in mulai pukul 14.00.', 'en' => 'Check-in starts at 2 PM.'],
            ],
            [
                'question' => ['id' => 'Apakah sarapan tersedia?', 'en' => 'Is breakfast available?'],
                'answer' => ['id' => 'Ya, sarapan bisa ditambahkan saat pemesanan.', 'en' => 'Yes, breakfast can be added when booking.'],
            ],
            [
                'question' => ['id' => 'Apakah bisa memesan lewat WhatsApp?', 'en' => 'Can I book via WhatsApp?'],
                'answer' => ['id' => 'Bisa. Staf kami akan membantu tanggal dan harga.', 'en' => 'Yes. Our staff will help with dates and pricing.'],
            ],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::firstOrCreate([
                'question->id' => $faq['question']['id'],
            ], [
                ...$faq,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}
