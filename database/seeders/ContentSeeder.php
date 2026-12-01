<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\SettingKey;
use App\Models\Faq;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Support\MediaConversions;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MediaConversions::withoutQueue(function (): void {
            $this->seedSettings();
            $this->call(PageSectionSeeder::class);
            $this->seedTestimonials();
            $this->seedFaqs();
        });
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

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'guest_name' => 'Nadia',
                'guest_origin' => 'Indonesia',
                'role' => ['id' => 'Tamu Indonesia', 'en' => 'Guest from Indonesia'],
                'quote' => ['id' => 'Paginya tenang sekali. Kami betah hanya di teras.', 'en' => 'The mornings were so quiet. We happily stayed on the terrace.'],
                'rating' => 5,
            ],
            [
                'guest_name' => 'Daniel',
                'guest_origin' => 'Australia',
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
