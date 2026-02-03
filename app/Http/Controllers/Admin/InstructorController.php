<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;

class InstructorController extends Controller
{
    public function index()
    {
        $instructors = Instructor::with('user')->paginate(20);
        return view('admin.instructors.index', compact('instructors'));
    }

    public function approve($id)
    {
        Instructor::where('id', $id)->update(['approved' => true]);
        return back()->with('success', 'Instructor approved.');
    }
}
