@extends('employee.layouts.em_layout')

@section('content')
<div class="container">
    <h2>Edit Leave Request</h2>

    <form action="{{ route('employee.leaves.update', $leave->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="leave_type" class="form-label">Leave Type</label>
            <select name="leave_type" id="leave_type" class="form-select" required>
                @foreach(['sick', 'annual', 'maternity', 'paternity', 'personal', 'emergency'] as $type)
                    <option value="{{ $type }}" {{ $leave->leave_type == $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" name="start_date" value="{{ $leave->start_date }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" name="end_date" value="{{ $leave->end_date }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="reason" class="form-label">Reason</label>
            <textarea name="reason" rows="4" class="form-control" required>{{ $leave->reason }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('employee.leaves.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
