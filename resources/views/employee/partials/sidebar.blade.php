<?php
// File: resources/views/employee/partials/sidebar.blade.php
?>
<div class="sidebar-header">
    <a href="{{ route('employee.dashboard') }}" class="sidebar-logo">
        <i class="fas fa-user-circle"></i>
        <span>Employee Portal</span>
    </a>
</div>

<div class="sidebar-nav">
    <!-- Main Section -->
    <div class="nav-section">
        <div class="nav-section-title">Main</div>
        <div class="nav-item">
            <a href="{{ route('employee.dashboard') }}" class="nav-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </div>
    </div>

    <!-- Personal Section -->
    <div class="nav-section">
        <div class="nav-section-title">Personal</div>
        <div class="nav-item">
            <a href="{{ route('employee.profile.show') }}" class="nav-link {{ request()->routeIs('employee.profile.*') ? 'active' : '' }}">
                <i class="fas fa-user"></i>
                <span>My Profile</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('employee.profile.edit') }}" class="nav-link {{ request()->routeIs('employee.profile.edit') ? 'active' : '' }}">
                <i class="fas fa-user-edit"></i>
                <span>Edit Profile</span>
            </a>
        </div>
    </div>

    <!-- Attendance Section -->
    <div class="nav-section">
        <div class="nav-section-title">Attendance</div>
        <div class="nav-item nav-dropdown {{ request()->routeIs('employee.attendance.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('employee.attendance.*') ? 'active' : '' }}">
                <i class="fas fa-clock"></i>
                <span>My Attendance</span>
            </a>
            <div class="nav-dropdown-menu">
                <div class="nav-item">
                    <a href="{{ route('employee.attendance.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.attendance.index') ? 'active' : '' }}">
                        <i class="fas fa-calendar-day"></i>
                        <span>Daily Attendance</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('employee.attendance.checkin') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.attendance.checkin') ? 'active' : '' }}">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Check In/Out</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('employee.attendance.history') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.attendance.history') ? 'active' : '' }}">
                        <i class="fas fa-history"></i>
                        <span>Attendance History</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Leave Section -->
<div class="nav-section">
    <div class="nav-section-title">Leave Management</div>
    <div class="nav-item nav-dropdown {{ request()->routeIs('employee.leaves.*') ? 'show' : '' }}">
        <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('employee.leaves.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-times"></i>
            <span>My Leaves</span>
        </a>
        <div class="nav-dropdown-menu">
            <div class="nav-item">
                <a href="{{ route('employee.leaves.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.leaves.index') ? 'active' : '' }}">
                    <i class="fas fa-list-alt"></i>
                    <span>Leave Requests</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('employee.leaves.create') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.leaves.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i>
                    <span>Apply for Leave</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('employee.leaves.balance') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.leaves.balance') ? 'active' : '' }}">
                    <i class="fas fa-balance-scale"></i>
                    <span>Leave Balance</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('employee.leaves.calendar') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.leaves.calendar') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Leave Calendar</span>
                </a>
            </div>
        </div>
    </div>
</div>
    <!-- Tasks Section -->
    <div class="nav-section">
        <div class="nav-section-title">Tasks & Projects</div>
        <div class="nav-item nav-dropdown {{ request()->routeIs('employee.tasks.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('employee.tasks.*') ? 'active' : '' }}">
                <i class="fas fa-tasks"></i>
                <span>My Tasks</span>
            </a>
            <div class="nav-dropdown-menu">
                <div class="nav-item">
                    <a href="{{ route('employee.tasks.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.tasks.index') ? 'active' : '' }}">
                        <i class="fas fa-list"></i>
                        <span>All Tasks</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Payroll Section -->
    <div class="nav-section">
        <div class="nav-section-title">Payroll</div>
        <div class="nav-item nav-dropdown {{ request()->routeIs('employee.payroll.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('employee.payroll.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i>
                <span>My Payroll</span>
            </a>
            <div class="nav-dropdown-menu">
                <div class="nav-item">
                    <a href="{{ route('employee.payroll.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.payroll.index') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <span>Pay Slips</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('employee.payroll.current') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.payroll.current') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i>
                        <span>Current Month</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('employee.payroll.tax-documents') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('employee.payroll.tax-documents') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i>
                        <span>Tax Documents</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Company Section -->
    <div class="nav-section">
        <div class="nav-section-title">Company</div>
        <div class="nav-item">
            <a href="{{ route('employee.company.directory') }}" class="nav-link {{ request()->routeIs('employee.company.directory') ? 'active' : '' }}">
                <i class="fas fa-address-book"></i>
                <span>Employee Directory</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('employee.company.holidays') }}" class="nav-link {{ request()->routeIs('employee.company.holidays') ? 'active' : '' }}">
                <i class="fas fa-calendar-plus"></i>
                <span>Company Holidays</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('employee.company.policies') }}" class="nav-link {{ request()->routeIs('employee.company.policies') ? 'active' : '' }}">
                <i class="fas fa-book"></i>
                <span>Company Policies</span>
            </a>
        </div>
    </div>
</div>
