@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">My Earnings</h1>
        <a href="{{ route('instructor.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to
            Dashboard</a>
    </div>

    <div class="bg-white overflow-hidden shadow rounded-lg px-4 py-5 sm:p-6 text-center">
        <dt class="text-sm font-medium text-gray-500 truncate">Total Earnings (Completed Lessons)</dt>
        <dd class="mt-1 text-5xl font-semibold text-green-600">${{ number_format($totalEarnings, 2) }}</dd>
        <p class="mt-4 text-sm text-gray-500">Payments are processed via Stripe weekly.</p>
    </div>
@endsection