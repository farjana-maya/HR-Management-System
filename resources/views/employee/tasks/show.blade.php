@extends('employee.layouts.em_layout')

@section('title', 'Task Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Task Details</h3>
                    <a href="{{ route('employee.tasks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Tasks
                    </a>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h4>{{ $task->title }}</h4>
                            <p class="text-muted mb-3">{{ $task->description }}</p>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Priority:</strong>
                                    <span class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Deadline:</strong> {{ $task->deadline->format('F d, Y') }}
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Assigned by:</strong> {{ $task->assignedBy->name ?? 'Admin' }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Assigned on:</strong> {{ $task->assigned_at->format('M d, Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Update Progress</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('employee.tasks.update-progress', $task) }}">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select name="status" id="status" class="form-select" required>
                                                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="progress" class="form-label">Progress (%)</label>
                                            <input type="range" name="progress" id="progress" 
                                                   class="form-range" min="0" max="100" 
                                                   value="{{ $task->progress }}" 
                                                   oninput="document.getElementById('progress-value').textContent = this.value + '%'">
                                            <div class="text-center">
                                                <span id="progress-value">{{ $task->progress }}%</span>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-save"></i> Update Progress
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h6>Current Progress</h6>
                                    <div class="progress mb-2" style="height: 25px;">
                                        <div class="progress-bar progress-bar-striped" 
                                             style="width: {{ $task->progress }}%">
                                            {{ $task->progress }}%
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="badge bg-{{ $task->status_color }}">
                                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                        </span>
                                        <small class="text-muted">
                                            Last updated: {{ $task->updated_at->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('status').addEventListener('change', function() {
    const progressSlider = document.getElementById('progress');
    const progressValue = document.getElementById('progress-value');
    
    if (this.value === 'completed') {
        progressSlider.value = 100;
        progressValue.textContent = '100%';
    } else if (this.value === 'pending') {
        progressSlider.value = 0;
        progressValue.textContent = '0%';
    }
});
</script>
@endpush
@endsection