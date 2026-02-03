<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\BookingRepositoryInterface;

class DashboardController extends Controller
{
    protected $bookingRepo;

    public function __construct(BookingRepositoryInterface $bookingRepo)
    {
        $this->bookingRepo = $bookingRepo;
    }

    public function index()
    {
        $bookings = $this->bookingRepo->getForLearner(auth()->id());
        return view('learner.dashboard', compact('bookings'));
    }
}
