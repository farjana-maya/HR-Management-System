<!-- Sidebar Header -->
<div class="sidebar-header">
    <a href="{{ route('hr.dashboard') }}" class="sidebar-logo">
        <i class="fas fa-user-tie"></i>
        <span>HR Manager</span>
    </a>
</div>

<!-- Navigation Menu -->
<div class="sidebar-nav">
    <!-- Dashboard -->
    <div class="nav-section">
        <div class="nav-section-title">Main</div>
        <div class="nav-item">
            <a href="{{ route('hr.dashboard') }}" class="nav-link {{ request()->routeIs('hr.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </div>
    </div>

    <!-- Employee Management -->
    <div class="nav-section">
        <div class="nav-section-title">Employee Management</div>
        
        <div class="nav-item nav-dropdown {{ request()->routeIs('hr.employees.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('hr.employees.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Employees</span>
            </a>
            <div class="nav-dropdown-menu">
                <div class="nav-item">
                    <a href="{{ route('hr.employees.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.employees.index') ? 'active' : '' }}">
                        <i class="fas fa-list"></i>
                        <span>All Employees</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.employees.create') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.employees.create') ? 'active' : '' }}">
                        <i class="fas fa-user-plus"></i>
                        <span>Add Employee</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports & Analytics -->
    <div class="nav-section">
        <div class="nav-section-title">Reports</div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-chart-bar"></i>
                <span>Employee Reports</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-calendar-check"></i>
                <span>Attendance Reports</span>
            </a>
        </div>
    </div>

    <!-- Attendance (Future Feature) -->
    <div class="nav-section">
        <div class="nav-section-title">Attendance</div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-clock"></i>
                <span>Daily Attendance</span>
                <small class="badge badge-secondary ms-2">Soon</small>
            </a>
        </div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-calendar-alt"></i>
                <span>Monthly Summary</span>
                <small class="badge badge-secondary ms-2">Soon</small>
            </a>
        </div>
    </div>

    <!-- Departments (View Only) -->
    <div class="nav-section">
        <div class="nav-section-title">Organization</div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-building"></i>
                <span>Departments</span>
                <small class="badge badge-info ms-2">View</small>
            </a>
        </div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-sitemap"></i>
                <span>Designations</span>
                <small class="badge badge-info ms-2">View</small>
            </a>
        </div>
    </div>

    <!-- Profile & Settings -->
    <div class="nav-section">
        <div class="nav-section-title">Account</div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-user-cog"></i>
                <span>My Profile</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-cogs"></i>
                <span>Settings</span>
            </a>
        </div>
    </div>

    <!-- Help & Support -->
    <div class="nav-section">
        <div class="nav-section-title">Support</div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-question-circle"></i>
                <span>Help Center</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-life-ring"></i>
                <span>Contact Support</span>
            </a>
        </div>
    </div>

    <!-- Logout -->
    <div class="nav-section">
        <div class="nav-item">
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent text-start w-100" style="color: #cbd5e1;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- HR Manager Info -->
<div class="px-3 py-2 mt-auto">
    <div class="text-center">
        <div class="text-light small">
            <i class="fas fa-shield-alt"></i> HR Manager Access
        </div>
        <div class="text-muted" style="font-size: 0.7rem;">
            Limited administrative privileges
        </div>
    </div>
</div>