@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Application Details</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Application #{{ $user->id }}</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user me-1"></i>
                Applicant Information
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        @if($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" class="img-fluid rounded mb-3" alt="Profile Image"
                                style="max-height: 300px;">
                        @else
                            <div class="alert alert-secondary">No Profile Image</div>
                        @endif

                        <h5>Current Status:
                            @if($user->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($user->status == 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @elseif($user->status == 'more_info_requested')
                                <span class="badge bg-warning text-dark">More Info Requested</span>
                            @else
                                <span class="badge bg-secondary">Pending</span>
                            @endif
                        </h5>
                    </div>
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px;">Full Name</th>
                                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $user->phone }}</td>
                            </tr>
                            <tr>
                                <th>Postcode</th>
                                <td>{{ $user->postcode }}</td>
                            </tr>
                            <tr>
                                <th>Transmission</th>
                                <td>{{ ucfirst($user->transmission) }}</td>
                            </tr>
                            <tr>
                                <th>Subject</th>
                                <td>{{ $user->subject }}</td>
                            </tr>
                            <tr>
                                <th>Details/Bio</th>
                                <td>{{ $user->details }}</td>
                            </tr>
                            <tr>
                                <th>Documents</th>
                                <td>
                                    @if($user->documents)
                                        <ul>
                                            @foreach(json_decode($user->documents, true) ?? [] as $doc)
                                                <li><a href="{{ Storage::url($doc) }}" target="_blank">View Document</a></li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">No additional documents uploaded.</span>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        <div class="mt-4">
                            <h4>Actions</h4>
                            <div class="d-flex gap-2">
                                @if($user->status !== 'approved')
                                    <form action="{{ route('admin.users.approve', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success"
                                            onclick="return confirm('Approve this user as Instructor?')">Approve
                                            Application</button>
                                    </form>
                                @endif

                                @if($user->status !== 'rejected')
                                    <form action="{{ route('admin.users.decline', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Reject this application?')">Reject</button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.users.request_info', $user) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-warning">Request More Info</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection