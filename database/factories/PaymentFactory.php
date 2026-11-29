<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'type' => PaymentType::Payment,
            'provider' => PaymentProvider::Xendit,
            'reference' => 'xendit-'.fake()->unique()->numerify('##########'),
            'amount' => 4500000,
            'status' => PaymentStatus::Succeeded,
            'method' => null,
            'paid_at' => now(),
            'payload' => ['status' => 'PAID'],
        ];
    }
}
