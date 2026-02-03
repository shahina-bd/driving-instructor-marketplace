<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Repositories\Interfaces\AvailabilityRepositoryInterface;
use App\Http\Requests\AvailabilityRequest;

class AvailabilityController extends Controller
{
    protected $availabilityRepo;

    public function __construct(AvailabilityRepositoryInterface $availabilityRepo)
    {
        $this->availabilityRepo = $availabilityRepo;
    }

    public function index()
    {
        $instructor = Instructor::where('user_id', auth()->id())->firstOrFail();
        $availabilities = $this->availabilityRepo->getForInstructor($instructor->id);
        return view('instructor.availability', compact('availabilities'));
    }

    public function store(AvailabilityRequest $request)
    {
        $instructor = Instructor::where('user_id', auth()->id())->firstOrFail();
        $this->availabilityRepo->createOrUpdate($instructor->id, $request->validated());

        return back()->with('success', 'Availability updated.');
    }
}
