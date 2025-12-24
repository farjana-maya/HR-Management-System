@extends('employee.layouts.em_layout')

@section('content')
<div class="container">
    <h2>Leave Request Details</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Type:</strong> {{ ucfirst($leave->leave_type) }}</p>
            <p><strong>From:</strong> {{ $leave->start_date }}</p>
            <p><strong>To:</strong> {{ $leave->end_date }}</p>
            <p><strong>Days Requested:</strong> {{ $leave->days_requested }}</p>
            <p><strong>Reason:</strong> {{ $leave->reason }}</p>
            <p><strong>Status:</strong>
                <span class="badge bg-{{ $leave->status == 'approved' ? 'success' : ($leave->status == 'rejected' ? 'danger' : 'warning') }}">
                    {{ ucfirst($leave->status) }}
                </span>
            </p>
            @if($leave->admin_notes)
                <p><strong>Admin Notes:</strong> {{ $leave->admin_notes }}</p>
            @endif
            @if($leave->approved_by)
                <p><strong>Approved By:</strong> {{ $leave->approver?->name }}</p>
                <p><strong>Approved At:</strong> {{ $leave->approved_at }}</p>
            @endif
        </div>
    </div>

    <a href="{{ route('employee.leaves.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
