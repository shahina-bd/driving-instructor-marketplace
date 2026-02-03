<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Instructor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Keep the dashboard focused on pending applications for quick access
        $applications = User::where('role', '!=', 'admin')
            ->whereIn('status', ['pending', 'more_info_requested'])
            ->latest()
            ->limit(10)
            ->get();

        // You might want to pass other stats here later (total bookings, revenue, etc.)

        return view('admin.dashboard', compact('applications'));
    }
}
