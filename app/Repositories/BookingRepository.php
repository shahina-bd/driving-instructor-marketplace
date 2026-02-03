<?php

namespace App\Repositories;

use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Models\Booking;

class BookingRepository implements BookingRepositoryInterface
{
    public function create(array $data): Booking
    {
        return Booking::create($data);
    }

    public function getForLearner(int $learnerId)
    {
        return Booking::where('learner_id', $learnerId)->orderBy('start_time', 'desc')->get();
    }

    public function getForInstructor(int $instructorId)
    {
        return Booking::where('instructor_id', $instructorId)->orderBy('start_time', 'desc')->get();
    }

    public function findById(int $id): ?Booking
    {
        return Booking::find($id);
    }
}
