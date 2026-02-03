@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Profile Info -->
        <div class="md:col-span-2">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Instructor Profile</h3>
                </div>
                <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                    <div class="flex items-center mb-6">
                        <div
                            class="h-24 w-24 rounded-full bg-indigo-100 flex items-center justify-center text-3xl font-bold text-indigo-600">
                            {{ substr($instructor->user->name, 0, 1) }}
                        </div>
                        <div class="ml-6">
                            <h1 class="text-2xl font-bold text-gray-900">{{ $instructor->user->name }}</h1>
                            <p class="text-gray-500">{{ $instructor->postcode }} • {{ ucfirst($instructor->transmission) }}
                            </p>
                            <p class="text-indigo-600 font-bold mt-1">${{ $instructor->hourly_rate }}/hr</p>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900 mb-2">About Me</h4>
                        <p class="text-gray-600">{{ $instructor->bio }}</p>
                    </div>
                    <div class="mt-6">
                        <h4 class="font-medium text-gray-900 mb-2">Vehicle</h4>
                        <p class="text-gray-600">{{ $instructor->vehicle_make }} {{ $instructor->vehicle_model }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="md:col-span-1">
            <div class="bg-white shadow sm:rounded-lg p-6 sticky top-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Book a Lesson</h3>

                @auth
                    @if(auth()->user()->role == 'learner')
                        <form action="{{ route('learner.booking.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="instructor_id" value="{{ $instructor->id }}">

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Start Time</label>
                                <input type="datetime-local" name="start_time"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm border p-2" required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">End Time</label>
                                <input type="datetime-local" name="end_time"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm border p-2" required>
                            </div>

                            <button type="submit"
                                class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 font-medium">
                                Request Booking
                            </button>
                        </form>
                    @else
                        <div class="bg-yellow-50 p-4 rounded-md text-yellow-700 text-sm">
                            Please log in as a learner to book lessons.
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <p class="text-gray-600 mb-4">Please log in to book.</p>
                        <a href="/login"
                            class="block w-full text-center bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700">Log
                            In</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
@endsection