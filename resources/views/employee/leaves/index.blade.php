@extends('employee.layouts.em_layout')

@section('content')
<div class="container">
    <h2>My Leave Requests</h2>

    <a href="{{ route('employee.leaves.create') }}" class="btn btn-primary mb-3">Apply for Leave</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($leaves->count())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Type</th>
                <th>From</th>
                <th>To</th>
                <th>Days</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaves as $leave)
                <tr>
                    <td>{{ ucfirst($leave->leave_type) }}</td>
                    <td>{{ $leave->start_date }}</td>
                    <td>{{ $leave->end_date }}</td>
                    <td>{{ $leave->days_requested }}</td>
                    <td>
                        <span class="badge bg-{{ $leave->status == 'approved' ? 'success' : ($leave->status == 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($leave->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('employee.leaves.show', $leave->id) }}" class="btn btn-sm btn-info">View</a>

                        @if($leave->status === 'pending')
                            <a href="{{ route('employee.leaves.edit', $leave->id) }}" class="btn btn-sm btn-secondary">Edit</a>

                            <form action="{{ route('employee.leaves.destroy', $leave->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to cancel this leave?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Cancel</button>
                            </form>
                        @endif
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
