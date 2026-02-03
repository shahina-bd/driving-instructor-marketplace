@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">My Dashboard</h1>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">My Bookings</h3>
        </div>
        <ul class="divide-y divide-gray-200">
            @forelse($bookings as $booking)
                <li class="px-4 py-4 sm:px-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-indigo-600 truncate">
                                Instructor: {{ $booking->instructor->user->name }}
                            </p>
                            <p class="flex items-center text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('M d, Y g:i A') }} -
                                {{ \Carbon\Carbon::parse($booking->end_time)->format('g:i A') }}
                            </p>
                        </div>
                        <div class="flex flex-col items-end">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($booking->status == 'completed') bg-green-100 text-green-800 
                                @elseif($booking->status == 'confirmed') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                            <p class="mt-1 text-sm text-gray-900 font-bold">${{ $booking->price }}</p>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-4 sm:px-6 text-center text-gray-500">
                    You haven't booked any lessons yet.
                    <a href="{{ route('search') }}" class="text-indigo-600 hover:text-indigo-500">Find an instructor</a>
                </li>
            @endforelse
        </ul>
    </div>
@endsection