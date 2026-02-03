<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\InstructorRepositoryInterface;

class InstructorProfileController extends Controller
{
    protected $instructorRepo;

    public function __construct(InstructorRepositoryInterface $instructorRepo)
    {
        $this->instructorRepo = $instructorRepo;
    }

    public function show($id)
    {
        $instructor = $this->instructorRepo->findById($id);

        if (!$instructor) {
            abort(404);
        }

        return view('frontend.instructor-profile', compact('instructor'));
    }
}
