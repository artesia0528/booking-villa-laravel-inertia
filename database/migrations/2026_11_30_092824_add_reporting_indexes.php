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
        Schema::table('payments', function (Blueprint $table): void {
            $table->index(['status', 'type', 'paid_at'], 'payments_status_type_paid_at_index');
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->index(['status', 'check_in'], 'bookings_status_check_in_index');
            $table->index(['status', 'check_out'], 'bookings_status_check_out_index');
            $table->index(['status', 'paid_at'], 'bookings_status_paid_at_index');
        });

        Schema::table('booking_nights', function (Blueprint $table): void {
            $table->index('night', 'booking_nights_night_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_nights', function (Blueprint $table): void {
            $table->dropIndex('booking_nights_night_index');
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropIndex('bookings_status_check_in_index');
            $table->dropIndex('bookings_status_check_out_index');
            $table->dropIndex('bookings_status_paid_at_index');
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->dropIndex('payments_status_type_paid_at_index');
        });
    }
};
