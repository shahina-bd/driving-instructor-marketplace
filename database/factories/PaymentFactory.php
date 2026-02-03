<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Booking;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'amount' => $this->faker->numberBetween(40, 100),
            'stripe_payment_id' => 'ch_' . $this->faker->md5(),
            'status' => 'succeeded',
        ];
    }
}
