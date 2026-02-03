<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Instructor;
use App\Models\Booking;
use App\Models\Availability;
use App\Models\Review;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        // 2. Create Learners
        $learners = User::factory(10)->create(['role' => 'learner']);

        // 3. Create Instructors with Availabilities
        $instructors = Instructor::factory(10)->create()->each(function ($instructor) {
            // Add availabilities
            Availability::factory(5)->create([
                'instructor_id' => $instructor->id,
            ]);
        });

        // 4. Create Bookings
        $instructors->each(function ($instructor) use ($learners) {
            // Create some bookings for each instructor
            Booking::factory(3)->create([
                'instructor_id' => $instructor->id,
                'learner_id' => $learners->random()->id,
            ])->each(function ($booking) {
                // If completed, add payment and review
                if ($booking->status === 'completed') {
                    Payment::factory()->create([
                        'booking_id' => $booking->id,
                        'amount' => $booking->price,
                    ]);

                    Review::factory()->create([
                        'booking_id' => $booking->id,
                        'instructor_id' => $booking->instructor_id,
                        'reviewer_id' => $booking->learner_id,
                    ]);
                }
            });
        });
    }
}
