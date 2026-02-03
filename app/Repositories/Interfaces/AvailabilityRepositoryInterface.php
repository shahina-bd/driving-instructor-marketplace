<?php

namespace App\Repositories\Interfaces;

use App\Models\Availability;

interface AvailabilityRepositoryInterface
{
    public function getForInstructor(int $instructorId);
    public function createOrUpdate(int $instructorId, array $data);
}
