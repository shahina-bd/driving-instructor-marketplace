@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Manage Availability</h1>
        <a href="{{ route('instructor.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to
            Dashboard</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Add Availability -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Set Hours</h3>
            <form action="{{ route('instructor.availability.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Day of Week</label>
                    <select name="day_of_week" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2">
                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                            <option value="{{ $day }}">{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Start Time</label>
                        <input type="time" name="start_time"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">End Time</label>
                        <input type="time" name="end_time"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" required>
                    </div>
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700">Save
                    Availability</button>
            </form>
        </div>

        <!-- Current Slots -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Current Slots</h3>
            <ul class="divide-y divide-gray-200">
                @forelse($availabilities as $slot)
                    <li class="py-3 flex justify-between">
                        <span class="font-medium">{{ $slot->day_of_week }}</span>
                        <span class="text-gray-500">{{ \Carbon\Carbon::parse($slot->start_time)->format('g:i A') }} -
                            {{ \Carbon\Carbon::parse($slot->end_time)->format('g:i A') }}</span>
                    </li>
                @empty
                    <li class="py-3 text-gray-500">No availability set.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection