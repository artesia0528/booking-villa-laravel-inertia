<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->restrictOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('units')->nullOnDelete();
            $table->string('type')->index();
            $table->string('slug')->unique();
            $table->json('name');
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->unsignedTinyInteger('bathrooms')->nullable();
            $table->unsignedInteger('max_guests')->default(2);
            $table->unsignedInteger('base_guests')->default(2);
            $table->unsignedInteger('min_stay')->default(1);
            $table->unsignedInteger('max_stay')->nullable();
            $table->unsignedBigInteger('base_price');
            $table->unsignedBigInteger('extra_guest_fee')->default(0);
            $table->unsignedBigInteger('cleaning_fee')->default(0);
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->boolean('allow_web_booking')->default(true);
            $table->boolean('allow_whatsapp')->default(true);
            $table->string('external_platform')->nullable();
            $table->string('external_url')->nullable();
            $table->string('ical_import_url')->nullable();
            $table->string('ical_export_token')->unique();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['is_active', 'is_featured', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
