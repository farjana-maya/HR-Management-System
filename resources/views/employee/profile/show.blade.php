@extends('employee.layouts.em_layout')

@section('title', 'My Profile')

@section('content')
<div class="row">
    <div class="col-lg-4">
        <!-- Profile Card -->
        <div class="card text-center">
            <div class="card-body">
                <div class="mb-3">
                    @if($employee->profile_image)
                        <img src="{{ asset('uploads/employees/' . $employee->profile_image) }}" 
                             class="rounded-circle shadow" width="120" height="120" alt="Profile Image">
                    @else
                        <div class="user-avatar mx-auto mb-2">
                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <h5 class="fw-bold">{{ $employee->name }}</h5>
                <p class="text-muted">{{ $employee->email }}</p>
                <span class="badge badge-success">Active</span>
                <div class="mt-3">
                    <a href="{{ route('employee.profile.edit') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit me-1"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Details -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title"><i class="fas fa-user me-2"></i> Profile Details</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Full Name</th>
                        <td>{{ $employee->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $employee->email }}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{ $employee->phone ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td>{{ $employee->address ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Joined</th>
                        <td>{{ $employee->created_at->format('d M, Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
