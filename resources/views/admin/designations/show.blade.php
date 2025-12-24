@extends('admin.layouts.admin')

@section('title', 'Designation Details')

@push('styles')
<style>
.detail-card {
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-radius: 15px;
    transition: transform 0.2s;
}
.detail-card:hover { transform: translateY(-2px); }
.info-item {
    padding: 1rem;
    border-bottom: 1px solid #f1f3f4;
}
.info-label { color: #6c757d; font-weight: 600; margin-bottom: 0.5rem; text-transform: uppercase; }
.info-value { color: #2d3436; margin: 0; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.designations.index') }}">Designations</a></li>
                    <li class="breadcrumb-item active">{{ $designation->title }}</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">{{ $designation->title }}</h1>
            <p class="text-muted mb-0">Designation details and information</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.designations.edit', $designation->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.designations.index') }}" class="btn btn-light">Back to List</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card detail-card mb-4">
                <div class="card-header bg-gradient-info text-white border-0">
                    <h6 class="card-title mb-0">Designation Information</h6>
                </div>
                <div class="card-body p-0">
                    <div class="info-item">
                        <div class="info-label">Title</div>
                        <h5 class="info-value">{{ $designation->title }}</h5>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Description</div>
                        <p class="info-value">
                            {{ $designation->description ?? 'No description provided' }}
                        </p>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Created Date</div>
                        <p class="info-value">
                            {{ $designation->created_at->format('F d, Y \a\t g:i A') }}
                        </p>
                    </div>
                    @if($designation->updated_at != $designation->created_at)
                    <div class="info-item">
                        <div class="info-label">Last Updated</div>
                        <p class="info-value">{{ $designation->updated_at->format('F d, Y \a\t g:i A') }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
