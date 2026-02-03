@extends('layouts.app')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Instructor Dashboard</h1>
        <div class="space-x-4">
            <a href="{{ route('instructor.availability.index') }}" class="text-indigo-600 hover:text-indigo-900">Manage
                Availability</a>
            <a href="{{ route('instructor.earnings') }}" class="text-indigo-600 hover:text-indigo-900">View Earnings</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white overflow-hidden shadow rounded-lg px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Approval Status</dt>
            <dd class="mt-1 text-3xl font-semibold text-gray-900">
                @if($instructor->approved)
                    <span class="text-green-600">Approved</span>
                @else
                    <span class="text-yellow-600">Pending</span>
                @endif
            </dd>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Hourly Rate</dt>
            <dd class="mt-1 text-3xl font-semibold text-gray-900">${{ $instructor->hourly_rate }}</dd>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Vehicle</dt>
            <dd class="mt-1 text-md font-semibold text-gray-900">{{ $instructor->vehicle_make }}
                {{ $instructor->vehicle_model }}</dd>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Upcoming Lessons</h3>
        </div>
        <div class="px-4 py-5 sm:px-6 text-gray-500">
            (Bookings list would go here - omitted for brevity but logic is same as learner dashboard)
        </div>
    </div>
@endsection