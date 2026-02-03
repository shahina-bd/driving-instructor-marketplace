<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Instructor;
use Carbon\Carbon;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $startTime = Carbon::instance($this->faker->dateTimeBetween('now', '+1 month'));
        $endTime = (clone $startTime)->addHour();

        return [
            'learner_id' => User::factory()->create(['role' => 'learner'])->id,
            'instructor_id' => Instructor::factory(),
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'completed', 'cancelled']),
            'price' => $this->faker->numberBetween(40, 100),
        ];
    }
}
