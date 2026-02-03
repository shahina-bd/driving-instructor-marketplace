<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Instructor;

class DashboardController extends Controller
{
    public function index()
    {
        // Get instructor profile for current user
        $instructor = Instructor::where('user_id', auth()->id())->first();

        if (!$instructor) {
            return redirect()->route('home')->with('error', 'Instructor profile not found.');
        }

        return view('instructor.dashboard', compact('instructor'));
    }
}
