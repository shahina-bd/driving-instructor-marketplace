<?php

namespace App\Services;

use App\Models\Booking;

class EarningsService
{
    public function total($instructorId)
    {
        return Booking::where('instructor_id', $instructorId)
            ->where('status', 'completed')
            ->sum('price');
    }
}
