
<?php
// File: resources/views/employee/partials/header.blade.php
?>
<div class="row">
    <div class="col-md-6">
        <div>
            <button class="btn btn-link sidebar-toggle d-md-none" type="button">
                <i class="fas fa-bars"></i>
            </button>
            <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
            @hasSection('breadcrumb')
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}">Dashboard</a></li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            @endif
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="d-flex justify-content-end align-items-center">
            <!-- Quick Actions -->
            <div class="dropdown me-3">
                <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-plus"></i> Quick Actions
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('employee.leaves.create') }}"><i class="fas fa-calendar-times me-2"></i>Apply for Leave</a></li>
                    <li><a class="dropdown-item" href="{{ route('employee.leaves.create') }}"><i class="fas fa-calendar-times me-2"></i>Apply for Leave</a></li>
                    <li><a class="dropdown-item" href="{{ route('employee.profile.edit') }}"><i class="fas fa-user-edit me-2"></i>Update Profile</a></li>
                </ul>
            </div>

            <!-- Notifications -->
            <div class="dropdown me-3">
                <button class="btn btn-link position-relative" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        2
                        <span class="visually-hidden">unread messages</span>
                    </span>
                </button>
               <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('employee.leaves.create') }}"><i class="fas fa-calendar-times me-2"></i>Apply for Leave</a></li>
                    <li><a class="dropdown-item" href="{{ route('employee.attendance.checkin') }}"><i class="fas fa-clock me-2"></i>Check In/Out</a></li>
                    <li><a class="dropdown-item" href="{{ route('employee.profile.edit') }}"><i class="fas fa-user-edit me-2"></i>Update Profile</a></li>
                </ul>
            </div>

            <!-- User Profile -->
            <div class="dropdown">
                <button class="user-profile-toggle" type="button" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'EM', 0, 2)) }}
                    </div>
                    <div class="user-info text-start">
                        <h6>{{ auth()->user()->name ?? 'Employee' }}</h6>
                        <span>{{ auth()->user()->designation ?? 'Employee' }}</span>
                    </div>
                    <i class="fas fa-chevron-down ms-2"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('employee.profile.index') }}"><i class="fas fa-user me-2"></i> My Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('employee.profile.edit') }}"><i class="fas fa-cog me-2"></i> Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>
</div>
