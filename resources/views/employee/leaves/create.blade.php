@extends('employee.layouts.em_layout')

@section('content')
<div class="container">
    <h2>Apply for Leave</h2>

    <form action="{{ route('employee.leaves.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="leave_type" class="form-label">Leave Type</label>
            <select name="leave_type" id="leave_type" class="form-select" required>
                <option value="">-- Select Type --</option>
                @foreach(['sick', 'annual', 'maternity', 'paternity', 'personal', 'emergency'] as $type)
                    <option value="{{ $type }}" {{ old('leave_type') == $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>
            @error('leave_type') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}" required>
            @error('start_date') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}" required>
            @error('end_date') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label for="reason" class="form-label">Reason</label>
            <textarea name="reason" id="reason" rows="4" class="form-control" required>{{ old('reason') }}</textarea>
            @error('reason') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-success">Submit</button>
        <a href="{{ route('employee.leaves.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
