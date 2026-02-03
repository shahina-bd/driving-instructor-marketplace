@extends('layouts.app')

@section('content')
    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <form action="{{ route('search') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700">Postcode</label>
                <input type="text" name="postcode" value="{{ request('postcode') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2"
                    placeholder="e.g. 2000">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Transmission</label>
                <select name="transmission"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2">
                    <option value="">Any</option>
                    <option value="automatic" {{ request('transmission') == 'automatic' ? 'selected' : '' }}>Automatic</option>
                    <option value="manual" {{ request('transmission') == 'manual' ? 'selected' : '' }}>Manual</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Test pre-booked?</label>
                <input type="date" name="test_date" value="{{ request('test_date') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2">
            </div>
            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Search</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($instructors as $instructor)
            <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow duration-300">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center">
                        <div
                            class="flex-shrink-0 bg-indigo-500 rounded-full h-12 w-12 flex items-center justify-center text-white text-xl font-bold">
                            {{ substr($instructor->user->name, 0, 1) }}
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $instructor->user->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $instructor->postcode }} •
                                {{ ucfirst($instructor->transmission) }}</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-gray-600 text-sm line-clamp-3">{{ $instructor->bio }}</p>
                    </div>
                    <div class="mt-4 flex justify-between items-center bg-gray-50 -mx-6 -mb-6 px-6 py-4 border-t">
                        <span class="text-indigo-600 font-bold">${{ $instructor->hourly_rate }}/hr</span>
                        <a href="{{ route('instructor.profile', $instructor->id) }}"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View Profile &rarr;</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-10 text-gray-500">
                No instructors found matching your criteria.
            </div>
        @endforelse
    </div>
    <div class="mt-6">
        {{ $instructors->links() }}
    </div>
@endsection