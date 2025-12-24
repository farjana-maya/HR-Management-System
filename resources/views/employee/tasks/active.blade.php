@extends('employee.layouts.em_layout')

@section('title', 'Active Tasks')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Active Tasks</h3>
                </div>
                <div class="card-body">
                    @if($tasks->count() > 0)
                        @foreach($tasks as $task)
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $task->title }}</h5>
                                    <p class="card-text">Due: {{ $task->due_date->format('M d, Y') }}</p>
                                    <div class="progress mb-2">
                                        <div class="progress-bar" style="width: {{ $task->progress }}%">{{ $task->progress }}%</div>
                                    </div>
                                    <span class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h4>No Active Tasks</h4>
                            <p class="text-muted">All tasks are completed!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection