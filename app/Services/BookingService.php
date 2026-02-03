<?php

namespace App\Services;

use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Models\Instructor;
use Carbon\Carbon;

class BookingService
{
    protected $bookingRepo;

    public function __construct(BookingRepositoryInterface $bookingRepo)
    {
        $this->bookingRepo = $bookingRepo;
    }

    public function bookLesson($learnerId, $instructorId, $startTime, $endTime)
    {
        $instructor = Instructor::findOrFail($instructorId);

        // Calculate price (simplified)
        $durationHours = Carbon::parse($startTime)->diffInHours(Carbon::parse($endTime));
        $price = $durationHours * $instructor->hourly_rate;

        return $this->bookingRepo->create([
            'learner_id' => $learnerId,
            'instructor_id' => $instructorId,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'price' => $price,
            'status' => 'pending',
        ]);
    }
}
