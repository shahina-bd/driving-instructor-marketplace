<?php

namespace App\Repositories\Interfaces;

use App\Models\Booking;

interface BookingRepositoryInterface
{
    public function create(array $data): Booking;
    public function getForLearner(int $learnerId);
    public function getForInstructor(int $instructorId);
    public function findById(int $id): ?Booking;
}
