<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Services\EarningsService;
use App\Models\Instructor;

class EarningsController extends Controller
{
    protected $earningsService;

    public function __construct(EarningsService $earningsService)
    {
        $this->earningsService = $earningsService;
    }

    public function index()
    {
        $instructor = Instructor::where('user_id', auth()->id())->firstOrFail();
        $totalEarnings = $this->earningsService->total($instructor->id);

        return view('instructor.earnings', compact('totalEarnings'));
    }
}
