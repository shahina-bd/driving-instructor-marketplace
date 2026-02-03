<?php

namespace App\Repositories;

use App\Repositories\Interfaces\AvailabilityRepositoryInterface;
use App\Models\Availability;

class AvailabilityRepository implements AvailabilityRepositoryInterface
{
    public function getForInstructor(int $instructorId)
    {
        return Availability::where('instructor_id', $instructorId)->get();
    }

    public function createOrUpdate(int $instructorId, array $data)
    {
        // Simplification: justcreate for now, logic can be complex
        return Availability::updateOrCreate(
            ['instructor_id' => $instructorId, 'day_of_week' => $data['day_of_week']],
            $data
        );
    }
}
