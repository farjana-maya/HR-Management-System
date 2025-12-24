<div class="row">
    <div class="col-md-6">
        <div class="d-flex align-items-center">
            <!-- Mobile Sidebar Toggle -->
            <button class="btn btn-link sidebar-toggle d-md-none me-3 p-0">
                <i class="fas fa-bars fs-5"></i>
            </button>
            
            <div>
                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('hr.dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="d-flex align-items-center justify-content-end gap-3">
            <!-- Notifications -->
            <div class="dropdown">
                <button class="btn btn-link position-relative p-2" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-bell fs-5 text-secondary"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                        3
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu-end" style="width: 350px;">
                    <div class="dropdown-header d-flex align-items-center justify-content-between">
                        <span class="fw-semibold">Notifications</span>
                        <span class="badge bg-primary">3 New</span>
                    </div>
                    <div class="dropdown-divider"></div>
                    
                    <a href="#" class="dropdown-item py-3 border-bottom">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-2">
                                    <i class="fas fa-user-plus text-warning"></i>
                                </div>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <div class="fw-semibold">New Employee Added</div>
                                <div class="text-muted small">John Doe joined Marketing department</div>
                                <div class="text-muted small">2 hours ago</div>
                            </div>
                        </div>
                    </a>
                    
                    <a href="#" class="dropdown-item py-3 border-bottom">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 rounded-circle p-2">
                                    <i class="fas fa-calendar-times text-info"></i>
                                </div>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <div class="fw-semibold">Leave Request</div>
                                <div class="text-muted small">Sarah requested 2 days leave</div>
                                <div class="text-muted small">4 hours ago</div>
                            </div>
                        </div>
                    </a>
                    
                    <a href="#" class="dropdown-item py-3">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2">
                                    <i class="fas fa-clock text-success"></i>
                                </div>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <div class="fw-semibold">Attendance Alert</div>
                                <div class="text-muted small">5 employees are late today</div>
                                <div class="text-muted small">6 hours ago</div>
                            </div>
                        </div>
                    </a>
                    
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-item text-center py-2">
                        <a href="#" class="text-decoration-none small">View All Notifications</a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dropdown">
                <button class="btn btn-link p-2" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-plus-circle fs-5 text-secondary"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <div class="dropdown-header">Quick Actions</div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('hr.employees.create') }}">
                        <i class="fas fa-user-plus me-2"></i> Add Employee
                    </a>
                    <a class="dropdown-item" href="{{ route('hr.attendance.create') }}">
                        <i class="fas fa-clock me-2"></i> Mark Attendance
                    </a>
                    <a class="dropdown-item" href="{{ route('hr.payroll.create') }}">
                        <i class="fas fa-money-bill-wave me-2"></i> Generate Payroll
                    </a>
                    <a class="dropdown-item" href="{{ route('hr.recruitment.jobs.create') }}">
                        <i class="fas fa-briefcase me-2"></i> Post Job
                    </a>
                </div>
            </div>

            <!-- Search -->
            <div class="position-relative">
                <input type="text" class="form-control form-control-sm" placeholder="Search..." style="width: 200px; padding-left: 2.5rem;">
                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            </div>

            <!-- User Profile -->
            <div class="dropdown user-profile">
                <button class="user-profile-toggle" type="button" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="user-info d-none d-lg-block text-start">
                        <h6>{{ auth()->user()->name }}</h6>
                        <span>HR Manager</span>
                    </div>
                    <i class="fas fa-chevron-down ms-2 text-muted"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <div class="dropdown-header">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="width: 50px; height: 50px;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                <div class="text-muted small">{{ auth()->user()->email }}</div>
                                <div class="text-muted small">HR Manager</div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-user me-2"></i> My Profile
                    </a>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-cog me-2"></i> Settings
                    </a>
                    <a class="dropdown-item" href="{{ route('hr.system.settings') }}">
                        <i class="fas fa-sliders-h me-2"></i> HR Settings
                    </a>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-question-circle me-2"></i> Help & Support
                    </a>
                    
                    <div class="dropdown-divider"></div>
                    
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>