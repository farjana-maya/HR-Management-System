@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h2>All Leave Requests</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($leaves->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Type</th>
                    <th>Dates</th>
                    <th>Days</th>
                    <th>Status</th>
                    <th>Approved By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leaves as $leave)
                    <tr>
                        <td>{{ $leave->employee->name ?? 'N/A' }}</td>
                        <td>{{ ucfirst($leave->leave_type) }}</td>
                        <td>{{ $leave->start_date }} to {{ $leave->end_date }}</td>
                        <td>{{ $leave->days_requested }}</td>
                        <td>
                            <span class="badge bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }}">
                                {{ ucfirst($leave->status) }}
                            </span>
                        </td>
                        <td>{{ $leave->approver->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.leaves.show', $leave->id) }}" class="btn btn-sm btn-info">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $leaves->links() }}
    @else
        <p>No leave requests found.</p>
    @endif
</div>
@endsection
