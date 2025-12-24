@extends('layouts.app')

@section('title', 'Home - HR Management System')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">Modern HR Management System</h1>
                        <p class="hero-subtitle">
                            Streamline your human resources processes with our comprehensive, 
                            user-friendly platform designed for modern businesses.
                        </p>
                        <div class="hero-buttons">
                            <a href="{{ route('register') }}" class="btn btn-primary-custom btn-custom me-3">
                                <i class="fas fa-rocket me-2"></i>Get Started
                            </a>
                            <a href="{{ route('frontend.about') }}" class="btn btn-outline-custom btn-custom">
                                <i class="fas fa-info-circle me-2"></i>Learn More
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <i class="fas fa-users-cog" style="font-size: 15rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-title">
                <h2>Powerful Features</h2>
                <p>Everything you need to manage your workforce efficiently and effectively</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Employee Management</h4>
                        <p>Comprehensive employee profiles, department organization, and role-based access control for streamlined workforce management.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h4>Attendance Tracking</h4>
                        <p>Real-time attendance monitoring, leave management, and automated reporting to keep track of workforce productivity.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <h4>Payroll Management</h4>
                        <p>Automated salary calculations, payment processing, and comprehensive payroll reports for accurate financial management.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h4>Task Assignment</h4>
                        <p>Efficient task distribution, progress tracking, and deadline management to boost team productivity and collaboration.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h4>Advanced Reports</h4>
                        <p>Detailed analytics and customizable reports for data-driven decision making and performance evaluation.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Secure Access</h4>
                        <p>Multi-level authentication, role-based permissions, and data encryption to ensure complete security and privacy.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ $totalEmployees ?? '500+' }}</span>
                        <span class="stat-label">Employees</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ $totalDepartments ?? '25+' }}</span>
                        <span class="stat-label">Departments</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ $totalCompanies ?? '100+' }}</span>
                        <span class="stat-label">Companies</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">99%</span>
                        <span class="stat-label">Satisfaction</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Preview Section -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-content">
                        <h2 class="mb-4">Why Choose Our HR System?</h2>
                        <p class="lead mb-4">
                            Our HR Management System is designed to simplify complex workforce management 
                            tasks while providing the flexibility and scalability your organization needs.
                        </p>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success me-3" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <div>
                                        <h5>User-Friendly Interface</h5>
                                        <p class="mb-0">Intuitive design that requires minimal training</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success me-3" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <div>
                                        <h5>Cloud-Based Solution</h5>
                                        <p class="mb-0">Access your data anywhere, anytime</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success me-3" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <div>
                                        <h5>Customizable Workflows</h5>
                                        <p class="mb-0">Adapt the system to your business needs</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success me-3" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <div>
                                        <h5>24/7 Support</h5>
                                        <p class="mb-0">Round-the-clock assistance when you need it</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <a href="{{ route('frontend.about') }}" class="btn btn-primary-custom btn-custom">
                                <i class="fas fa-arrow-right me-2"></i>Learn More About Us
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="text-center">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="bg-light p-4 rounded-3">
                                    <i class="fas fa-user-tie text-primary" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">Admin Panel</h6>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light p-4 rounded-3">
                                    <i class="fas fa-users-cog text-success" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">Manager Tools</h6>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light p-4 rounded-3">
                                    <i class="fas fa-user text-info" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">Employee Portal</h6>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light p-4 rounded-3">
                                    <i class="fas fa-chart-line text-warning" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">Analytics</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5" style="background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);">
        <div class="container">
            <div class="text-center text-white">
                <h2 class="mb-4">Ready to Transform Your HR Management?</h2>
                <p class="lead mb-4">Join thousands of companies that trust our platform for their HR needs</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('register') }}" class="btn btn-light btn-custom">
                        <i class="fas fa-user-plus me-2"></i>Create Account
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-custom">
                        <i class="fas fa-sign-in-alt me-2"></i>Login Now
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Counter animation
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number');
        const speed = 200;

        counters.forEach(counter => {
            const target = parseInt(counter.innerText.replace(/[^\d]/g, ''));
            const count = +counter.innerText.replace(/[^\d]/g, '');

            const inc = target / speed;

            if (count < target) {
                counter.innerText = Math.ceil(count + inc);
                setTimeout(() => animateCounters(), 1);
            } else {
                counter.innerText = target;
            }
        });
    }

    // Trigger animation when stats section is in view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.unobserve(entry.target);
            }
        });
    });

    const statsSection = document.querySelector('.stats');
    if (statsSection) {
        observer.observe(statsSection);
    }
</script>
@endpush