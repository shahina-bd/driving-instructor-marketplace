<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Services\BookingService;
use App\Http\Requests\BookingRequest;
use App\Repositories\Interfaces\BookingRepositoryInterface;

class BookingController extends Controller
{
    protected $bookingService;
    protected $bookingRepo;

    public function __construct(BookingService $bookingService, BookingRepositoryInterface $bookingRepo)
    {
        $this->bookingService = $bookingService;
        $this->bookingRepo = $bookingRepo;
    }

    public function store(BookingRequest $request)
    {
        $booking = $this->bookingService->bookLesson(
            auth()->id(),
            $request->instructor_id,
            $request->start_time,
            $request->end_time
        );

        return redirect()->route('learner.dashboard')->with('success', 'Booking requested!');
    }
}
