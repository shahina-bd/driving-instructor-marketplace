@extends('layouts.app')

@section('content')
    <div class="relative bg-gray-50 overflow-hidden">
        <div class="relative pt-6 pb-16 sm:pb-24">
            <div class="mt-16 mx-auto max-w-7xl px-4 sm:mt-24 sm:px-6">
                <div class="text-center">
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                        <span class="block">Discover Top Driving Instructors Near You</span>
                    </h1>
                    <div class="mt-4 flex justify-center items-center space-x-2 text-sm text-gray-600">
                        <svg class="h-6 w-6" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path fill="#EA4335"
                                d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                            <path fill="#4285F4"
                                d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
                            <path fill="#FBBC05"
                                d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
                            <path fill="#34A853"
                                d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
                            <path fill="none" d="M0 0h48v48H0z" />
                        </svg>
                        <span class="font-bold text-gray-900">Rated 4.9</span>
                        <span class="text-yellow-400">★★★★★</span>
                        <span>(10,000+)</span>
                    </div>
                </div>

                <!-- Search Box -->
                <div class="mt-10 max-w-5xl mx-auto bg-white rounded-xl shadow-lg p-6">
                    <form action="{{ route('search') }}" method="GET"
                        class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                        <!-- Pick-up Location -->
                        <div class="col-span-1 md:col-span-1">
                            <label for="postcode" class="block text-sm font-bold text-gray-700 mb-1">Pick-up Location <span
                                    class="text-yellow-500">*</span></label>
                            <div class="relative">
                                <input type="text" name="postcode" id="postcode" value="{{ old('postcode') }}"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-3 border @error('postcode') border-red-500 @enderror"
                                    placeholder="Enter your postcode" required>
                                @error('postcode')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Transmission -->
                        <div class="col-span-1 md:col-span-1">
                            <label for="transmission" class="block text-sm font-bold text-gray-700 mb-1">Transmission <span
                                    class="text-yellow-500">*</span></label>
                            <select name="transmission" id="transmission"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-3 border">
                                <option value="automatic">Automatic</option>
                                <option value="manual">Manual</option>
                            </select>
                        </div>

                        <!-- Test pre-booked -->
                        <div class="col-span-1 md:col-span-1">
                            <label for="test_date" class="block text-sm font-bold text-gray-700 mb-1">Test
                                pre-booked?</label>
                            <input type="date" name="test_date" id="test_date"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-3 border"
                                placeholder="Select date">
                        </div>

                        <!-- Search Button -->
                        <div class="col-span-1 md:col-span-1">
                            <button type="submit"
                                class="w-full flex items-center justify-center rounded-md border border-transparent bg-gray-100 px-6 py-3 text-base font-medium text-gray-700 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <svg class="h-5 w-5 mr-2 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Search
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-8 text-center">
                    <h2 class="text-xl font-bold text-gray-900">Connecting You to Top Driving Instructors in the UK</h2>
                </div>
            </div>
        </div>
    </div>
@endsection