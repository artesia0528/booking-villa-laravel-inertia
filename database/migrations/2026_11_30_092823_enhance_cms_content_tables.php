<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table): void {
            $table->foreignId('unit_id')
                ->nullable()
                ->after('id')
                ->constrained('units')
                ->nullOnDelete();
            $table->string('guest_name')->nullable()->after('name');
            $table->string('guest_origin')->nullable()->after('guest_name');
            $table->date('stayed_at')->nullable()->after('guest_origin');
            $table->boolean('is_featured')->default(false)->after('rating');
        });

        DB::table('testimonials')
            ->select('id', 'name')
            ->whereNotNull('name')
            ->chunkById(500, function ($testimonials): void {
                foreach ($testimonials as $testimonial) {
                    $translations = json_decode((string) $testimonial->name, true);
                    $guestName = is_array($translations)
                        ? ($translations['id'] ?? $translations['en'] ?? null)
                        : null;

                    DB::table('testimonials')
                        ->where('id', $testimonial->id)
                        ->update(['guest_name' => is_scalar($guestName) ? (string) $guestName : null]);
                }
            });

        Schema::table('testimonials', function (Blueprint $table): void {
            $table->dropColumn('name');
        });

        Schema::table('faqs', function (Blueprint $table): void {
            $table->foreignId('unit_id')
                ->nullable()
                ->after('id')
                ->constrained('units')
                ->nullOnDelete();
            $table->string('category')->nullable()->after('id');
        });

        Schema::table('gallery_items', function (Blueprint $table): void {
            $table->foreignId('unit_id')
                ->nullable()
                ->after('id')
                ->constrained('units')
                ->nullOnDelete();
        });

        foreach (['terms' => 'legal-terms', 'privacy' => 'legal-privacy', 'cancellation' => 'legal-cancellation'] as $key => $page) {
            DB::table('page_sections')
                ->where('page', 'legal')
                ->where('key', $key)
                ->update(['page' => $page]);
        }

        DB::table('page_sections')
            ->where('page', 'home')
            ->where('key', 'featured')
            ->update(['type' => 'featured_villas']);
        DB::table('page_sections')
            ->where('page', 'home')
            ->where('key', 'testimonials')
            ->update(['type' => 'testimonials']);
        DB::table('page_sections')
            ->where('page', 'faq')
            ->where('key', 'intro')
            ->update(['type' => 'faq_list']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table): void {
            $table->json('name')->nullable()->after('id');
        });

        DB::table('testimonials')
            ->select('id', 'guest_name')
            ->chunkById(500, function ($testimonials): void {
                foreach ($testimonials as $testimonial) {
                    $guestName = (string) ($testimonial->guest_name ?? '');

                    DB::table('testimonials')
                        ->where('id', $testimonial->id)
                        ->update(['name' => json_encode(['id' => $guestName, 'en' => $guestName], JSON_UNESCAPED_UNICODE)]);
                }
            });

        Schema::table('testimonials', function (Blueprint $table): void {
            $table->dropForeign(['unit_id']);
            $table->dropColumn(['guest_name', 'guest_origin', 'stayed_at', 'is_featured', 'unit_id']);
        });

        Schema::table('faqs', function (Blueprint $table): void {
            $table->dropForeign(['unit_id']);
            $table->dropColumn(['category', 'unit_id']);
        });

        Schema::table('gallery_items', function (Blueprint $table): void {
            $table->dropForeign(['unit_id']);
            $table->dropColumn('unit_id');
        });

        foreach (['terms' => 'legal-terms', 'privacy' => 'legal-privacy', 'cancellation' => 'legal-cancellation'] as $key => $page) {
            DB::table('page_sections')
                ->where('page', $page)
                ->where('key', $key)
                ->update(['page' => 'legal']);
        }

        DB::table('page_sections')
            ->where('page', 'home')
            ->where('key', 'featured')
            ->update(['type' => 'cards']);
        DB::table('page_sections')
            ->where('page', 'home')
            ->where('key', 'testimonials')
            ->update(['type' => 'cards']);
        DB::table('page_sections')
            ->where('page', 'faq')
            ->where('key', 'intro')
            ->update(['type' => 'faq']);
    }
};
