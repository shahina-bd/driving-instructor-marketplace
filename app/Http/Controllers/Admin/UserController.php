<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Instructor;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function approve(User $user)
    {
        $user->update([
            'role' => 'instructor',
            'is_approved' => true,
            'status' => 'approved',
        ]);

        Instructor::firstOrCreate(
            ['user_id' => $user->id],
            [
                'postcode' => $user->postcode,
                'transmission' => $user->transmission,
                'bio' => $user->details,
                'approved' => true,
            ]
        );

        return redirect()->back()->with('success', 'User approved successfully.');
    }

    public function decline(User $user)
    {
        $user->update([
            'is_approved' => false,
            'status' => 'rejected',
        ]);

        return redirect()->back()->with('success', 'User application declined.');
    }

    public function requestMoreInfo(User $user)
    {
        $user->update([
            'is_approved' => false,
            'status' => 'more_info_requested',
        ]);

        return redirect()->back()->with('success', 'Requested more info from user.');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Cannot delete admin users.');
        }

        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
