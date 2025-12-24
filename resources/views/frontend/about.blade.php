@extends('layouts.frontend')

@section('title', 'About Us - HR Management System')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="py-3">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About Us</li>
            </ol>
        </div>
    </nav>

    <!-- About Hero Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-primary mb-4">About Our HR Management System</h1>
                    <p class="lead text-muted mb-4">
                        We provide comprehensive human resources management solutions designed to streamline
                        workforce operations, enhance productivity, and drive organizational success.
                    </p>
                    <div class="d-flex gap-3">
                        <div class="text-center">
                            <div class="h2 text-primary fw-bold">{{ $departments->count() }}</div>
                            <small class="text-muted">Active Departments</small>
                        </div>
                        <div class="text-center">
                            <div class="h2 text-success fw-bold">500+</div>
                            <small class="text-muted">Happy Employees</small>
                        </div>
                        <div class="text-center">
                            <div class="h2 text-info fw-bold">99%</div>
                            <small class="text-muted">Satisfaction Rate</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <i class="fas fa-building text-primary" style="font-size: 12rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary rounded-circle p-3 me-3">
                                    <i class="fas fa-bullseye text-white fa-2x"></i>
                                </div>
                                <h3 class="h4 mb-0">Our Mission</h3>
                            </div>
                            <p class="text-muted">
                                To empower organizations with innovative HR management tools that simplify complex
                                workforce operations, foster employee engagement, and drive sustainable business growth
                                through technology-driven solutions.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success rounded-circle p-3 me-3">
                                    <i class="fas fa-eye text-white fa-2x"></i>
                                </div>
                                <h3 class="h4 mb-0">Our Vision</h3>
                            </div>
                            <p class="text-muted">
                                To be the leading provider of comprehensive HR management systems worldwide,
                                recognized for our commitment to innovation, user experience, and delivering
                                measurable value to organizations of all sizes.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary">Why Choose Our Platform?</h2>
                <p class="lead text-muted">Comprehensive features designed for modern HR management</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary rounded-circle p-3 d-inline-block mb-3">
                                <i class="fas fa-users text-white fa-2x"></i>
                            </div>
                            <h5 class="card-title">Employee Management</h5>
                            <p class="card-text text-muted">
                                Complete employee lifecycle management from onboarding to offboarding
                                with comprehensive profile management and organizational structure.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="card-body text-center p-4">
                            <div class="bg-success rounded-circle p-3 d-inline-block mb-3">
                                <i class="fas fa-calendar-check text-white fa-2x"></i>
                            </div>
                            <h5 class="card-title">Attendance & Leave</h5>
                            <p class="card-text text-muted">
                                Automated attendance tracking, leave management, and comprehensive
                                reporting for better workforce management and compliance.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="card-body text-center p-4">
                            <div class="bg-info rounded-circle p-3 d-inline-block mb-3">
                                <i class="fas fa-dollar-sign text-white fa-2x"></i>
                            </div>
                            <h5 class="card-title">Payroll & Finance</h5>
                            <p class="card-text text-muted">
                                Streamlined payroll processing, salary management, and financial
                                reporting with automated calculations and compliance features.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="card-body text-center p-4">
                            <div class="bg-warning rounded-circle p-3 d-inline-block mb-3">
                                <i class="fas fa-chart-bar text-white fa-2x"></i>
                            </div>
                            <h5 class="card-title">Analytics & Reports</h5>
                            <p class="card-text text-muted">
                                Powerful analytics and customizable reports for data-driven
                                decision making and performance evaluation.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="card-body text-center p-4">
                            <div class="bg-danger rounded-circle p-3 d-inline-block mb-3">
                                <i class="fas fa-shield-alt text-white fa-2x"></i>
                            </div>
                            <h5 class="card-title">Security & Compliance</h5>
                            <p class="card-text text-muted">
                                Enterprise-grade security with role-based access control,
                                data encryption, and compliance with industry standards.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="card-body text-center p-4">
                            <div class="bg-secondary rounded-circle p-3 d-inline-block mb-3">
                                <i class="fas fa-mobile-alt text-white fa-2x"></i>
                            </div>
                            <h5 class="card-title">Mobile Access</h5>
                            <p class="card-text text-muted">
                                Access your HR data anywhere with our responsive mobile interface
                                and dedicated mobile applications for iOS and Android.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Departments Section -->
    @if($departments->count() > 0)
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary">Our Departments</h2>
                <p class="lead text-muted">Explore our organizational structure and team composition</p>
            </div>

            <div class="row g-4">
                @foreach($departments as $department)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary rounded-circle p-2 me-3">
                                    <i class="fas fa-building text-white"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">{{ $department->name }}</h5>
                                    <small class="text-muted">{{ $department->employee_count ?? 0 }} employees</small>
                                </div>
                            </div>
                            <p class="card-text text-muted mb-3">
                                {{ $department->description ?? 'Department description not available.' }}
                            </p>
                            <a href="{{ route('frontend.department.employees', $department->id) }}"
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-users me-1"></i>View Employees
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">Ready to Get Started?</h2>
            <p class="lead mb-4">
                Join thousands of organizations that trust our HR management platform
                for their workforce management needs.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-rocket me-2"></i>Start Free Trial
                </a>
                <a href="{{ route('frontend.employees') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-users me-2"></i>View Our Team
                </a>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}
</style>
@endpush
