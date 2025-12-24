@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h2>Leave Details</h2>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Employee:</strong> {{ $leave->employee->name ?? 'N/A' }}</p>
            <p><strong>Leave Type:</strong> {{ ucfirst($leave->leave_type) }}</p>
            <p><strong>From:</strong> {{ $leave->start_date }}</p>
            <p><strong>To:</strong> {{ $leave->end_date }}</p>
            <p><strong>Days Requested:</strong> {{ $leave->days_requested }}</p>
            <p><strong>Reason:</strong> {{ $leave->reason }}</p>
            <p><strong>Status:</strong> 
                <span class="badge bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }}">
                    {{ ucfirst($leave->status) }}
                </span>
            </p>
            @if($leave->admin_notes)
                <p><strong>Admin Notes:</strong> {{ $leave->admin_notes }}</p>
            @endif
        </div>
    </div>

    @if($leave->status === 'pending')
        <form action="{{ route('admin.leaves.updateStatus', $leave->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="status" class="form-label">Update Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="approved">Approve</option>
                    <option value="rejected">Reject</option>
                </select>
                @error('status') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="admin_notes" class="form-label">Admin Notes (optional)</label>
                <textarea name="admin_notes" id="admin_notes" rows="3" class="form-control">{{ old('admin_notes') }}</textarea>
                @error('admin_notes') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-success">Submit Decision</button>
            <a href="{{ route('admin.leaves.index') }}" class="btn btn-secondary">Back</a>
        </form>
    @else
        <a href="{{ route('admin.leaves.index') }}" class="btn btn-secondary">Back to List</a>
    @endif
</div>
@endsection
