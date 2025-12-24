@extends('layouts.frontend')

@section('title', $department->name . ' - Our Team - HR Management System')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="py-3">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('frontend.employees') }}">Our Team</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $department->name }}</li>
            </ol>
        </div>
    </nav>

    <!-- Department Header -->
    <section class="py-4 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle p-3 me-3">
                            <i class="fas fa-building text-white fa-2x"></i>
                        </div>
                        <div>
                            <h1 class="display-5 fw-bold text-primary mb-1">{{ $department->name }}</h1>
                            <p class="lead text-muted mb-0">
                                {{ $department->description ?? 'Department description not available.' }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-column align-items-lg-end gap-2">
                        <span class="badge bg-primary fs-6 px-3 py-2">
                            <i class="fas fa-users me-1"></i>{{ $employees->total() }} Team Members
                        </span>
                        <a href="{{ route('frontend.employees') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-1"></i>View All Employees
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Department Stats -->
    <section class="py-3">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center p-3">
                            <div class="h4 text-primary mb-1">{{ $employees->total() }}</div>
                            <small class="text-muted">Total Employees</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center p-3">
                            <div class="h4 text-success mb-1">{{ $employees->where('status', 'active')->count() }}</div>
                            <small class="text-muted">Active Employees</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center p-3">
                            <div class="h4 text-info mb-1">{{ $employees->where('gender', 'male')->count() }}</div>
                            <small class="text-muted">Male Employees</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center p-3">
                            <div class="h4 text-warning mb-1">{{ $employees->where('gender', 'female')->count() }}</div>
                            <small class="text-muted">Female Employees</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Employees Grid -->
    <section class="py-4">
        <div class="container">
            @if($employees->count() > 0)
                <div class="row g-4">
                    @foreach($employees as $employee)
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm employee-card">
                            <div class="card-body p-4">
                                <!-- Employee Photo -->
                                <div class="text-center mb-3">
                                    <div class="employee-photo mx-auto">
                                        @if($employee->photo)
                                            <img src="{{ $employee->profile_photo }}"
                                                 alt="{{ $employee->name }}"
                                                 class="rounded-circle img-fluid">
                                        @else
                                            <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="fas fa-user fa-2x text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Employee Info -->
                                <div class="text-center mb-3">
                                    <h5 class="card-title mb-1">{{ $employee->name }}</h5>
                                    <p class="text-muted mb-2">{{ $employee->designation_name }}</p>
                                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                        <span class="badge {{ $employee->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($employee->status) }}
                                        </span>
                                        @if($employee->gender)
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($employee->gender) }}
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Contact Info -->
                                <div class="employee-details">
                                    @if($employee->email)
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-envelope text-muted me-2" style="width: 16px;"></i>
                                        <small class="text-muted">{{ $employee->email }}</small>
                                    </div>
                                    @endif

                                    @if($employee->phone)
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-phone text-muted me-2" style="width: 16px;"></i>
                                        <small class="text-muted">{{ $employee->phone }}</small>
                                    </div>
                                    @endif

                                    @if($employee->join_date)
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-calendar text-muted me-2" style="width: 16px;"></i>
                                        <small class="text-muted">Joined {{ $employee->join_date_format }}</small>
                                    </div>
                                    @endif

                                    @if($employee->salary)
                                    <div class="d-flex align-items-center mb-0">
                                        <i class="fas fa-dollar-sign text-muted me-2" style="width: 16px;"></i>
                                        <small class="text-muted">{{ $employee->formatted_salary }}</small>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $employees->appends(request()->query())->links() }}
                </div>
            @else
                <!-- No Results -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-users fa-4x text-muted"></i>
                    </div>
                    <h3 class="text-muted">No employees found in this department</h3>
                    <p class="text-muted">
                        There are currently no employees assigned to the {{ $department->name }} department.
                    </p>
                    <a href="{{ route('frontend.employees') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-1"></i>View All Employees
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Other Departments -->
    @if($departments->count() > 1)
    <section class="py-4 bg-light">
        <div class="container">
            <div class="text-center mb-4">
                <h3 class="text-primary">Other Departments</h3>
                <p class="text-muted">Explore employees in other departments</p>
            </div>

            <div class="row g-3 justify-content-center">
                @foreach($departments->where('id', '!=', $department->id) as $dept)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('frontend.department.employees', $dept->id) }}"
                       class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 department-card">
                            <div class="card-body text-center p-3">
                                <div class="bg-primary rounded-circle p-3 d-inline-block mb-2">
                                    <i class="fas fa-building text-white"></i>
                                </div>
                                <h6 class="card-title mb-1">{{ $dept->name }}</h6>
                                <small class="text-muted">{{ $dept->employee_count ?? 0 }} members</small>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection

@push('styles')
<style>
.employee-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.employee-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.employee-photo {
    width: 80px;
    height: 80px;
}

.employee-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder {
    width: 80px;
    height: 80px;
    background-color: #f8f9fa;
}

.employee-details small {
    word-break: break-all;
}

.department-card {
    transition: transform 0.3s ease;
}

.department-card:hover {
    transform: translateY(-2px);
}
</style>
@endpush
