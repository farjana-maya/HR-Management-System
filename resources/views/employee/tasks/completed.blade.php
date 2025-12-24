@extends('employee.layouts.em_layout')

@section('title', 'Completed Tasks')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Completed Tasks</h3>
                </div>
                <div class="card-body">
                    @if($tasks->count() > 0)
                        @foreach($tasks as $task)
                            <div class="card mb-3 border-success">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $task->title }}</h5>
                                    <p class="card-text">Completed: {{ $task->due_date->format('M d, Y') }}</p>
                                    <span class="badge bg-success">Completed</span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h4>No Completed Tasks</h4>
                            <p class="text-muted">No tasks have been completed yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection