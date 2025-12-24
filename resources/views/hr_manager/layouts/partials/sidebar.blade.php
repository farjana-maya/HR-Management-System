<div class="sidebar-header">
    <a href="{{ route('hr.dashboard') }}" class="sidebar-logo">
        <i class="fas fa-users-cog"></i>
        <span>HR Manager</span>
    </a>
</div>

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
        <div class="nav-section-title">Human Resources</div>
        <div class="nav-item nav-dropdown {{ request()->routeIs('hr.employees.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('hr.employees.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Employee Management</span>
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

    <!-- Attendance Management -->
    <div class="nav-section">
        <div class="nav-section-title">Attendance</div>
        <div class="nav-item nav-dropdown {{ request()->routeIs('hr.attendance.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('hr.attendance.*') ? 'active' : '' }}">
                <i class="fas fa-clock"></i>
                <span>Attendance Management</span>
            </a>
            <div class="nav-dropdown-menu">
                <div class="nav-item">
                    <a href="{{ route('hr.attendance.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.attendance.index') ? 'active' : '' }}">
                        <i class="fas fa-calendar-day"></i>
                        <span>Daily Attendance</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.attendance.create') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.attendance.create') ? 'active' : '' }}">
                        <i class="fas fa-plus-circle"></i>
                        <span>Mark Attendance</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.attendance.daily-report') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.attendance.daily-report') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Daily Reports</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.attendance.monthly-report') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.attendance.monthly-report') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span>Monthly Reports</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Leave Management -->
    <div class="nav-section">
        <div class="nav-section-title">Leave</div>
        <div class="nav-item nav-dropdown {{ request()->routeIs('hr.leaves.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('hr.leaves.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-times"></i>
                <span>Leave Management</span>
            </a>
            <div class="nav-dropdown-menu">
                <div class="nav-item">
                    <a href="{{ route('hr.leaves.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.leaves.index') ? 'active' : '' }}">
                        <i class="fas fa-list-alt"></i>
                        <span>All Leave Requests</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.leaves.index') }}?status=pending" class="nav-link nav-dropdown-item">
                        <i class="fas fa-hourglass-half"></i>
                        <span>Pending Requests</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.leaves.calendar') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.leaves.calendar') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Leave Calendar</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.leaves.balance-report') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.leaves.balance-report') ? 'active' : '' }}">
                        <i class="fas fa-balance-scale"></i>
                        <span>Leave Balance</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Payroll Management -->
    <div class="nav-section">
        <div class="nav-section-title">Finance</div>
        <div class="nav-item nav-dropdown {{ request()->routeIs('hr.payroll.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('hr.payroll.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i>
                <span>Payroll / Salary Management</span>
            </a>
            <div class="nav-dropdown-menu">
                <div class="nav-item">
                    <a href="{{ route('hr.payroll.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.payroll.index') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <span>All Payrolls</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.payroll.create') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.payroll.create') ? 'active' : '' }}">
                        <i class="fas fa-plus"></i>
                        <span>Generate Payroll</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.payroll.index') }}?status=pending" class="nav-link nav-dropdown-item">
                        <i class="fas fa-clock"></i>
                        <span>Pending Payrolls</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.payroll.index') }}?status=paid" class="nav-link nav-dropdown-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Paid Payrolls</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recruitment -->
    <div class="nav-section">
        <div class="nav-section-title">Recruitment</div>
        <div class="nav-item nav-dropdown {{ request()->routeIs('hr.recruitment.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('hr.recruitment.*') ? 'active' : '' }}">
                <i class="fas fa-user-tie"></i>
                <span>Recruitment</span>
            </a>
            <div class="nav-dropdown-menu">
                <div class="nav-item">
                    <a href="{{ route('hr.recruitment.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.recruitment.index') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Recruitment Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.recruitment.jobs') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.recruitment.jobs*') ? 'active' : '' }}">
                        <i class="fas fa-briefcase"></i>
                        <span>Job Openings</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.recruitment.candidates') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.recruitment.candidates') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Candidates</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.recruitment.interviews') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.recruitment.interviews') ? 'active' : '' }}">
                        <i class="fas fa-handshake"></i>
                        <span>Interviews</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports & Analytics -->
    <div class="nav-section">
        <div class="nav-section-title">Analytics</div>
        <div class="nav-item nav-dropdown {{ request()->routeIs('hr.reports.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('hr.reports.*') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Reports / Analytics</span>
            </a>
            <div class="nav-dropdown-menu">
                <div class="nav-item">
                    <a href="{{ route('hr.reports.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.reports.index') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Reports Dashboard</span>
                    </a>
                </div>
                
                <!-- Employee Reports Submenu -->
                <div class="nav-item">
                    <div class="nav-section-title" style="padding-left: 3.5rem; margin-bottom: 0.5rem; margin-top: 0.5rem;">Employee Reports</div>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.reports.employees') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.reports.employees') ? 'active' : '' }}" style="padding-left: 4rem;">
                        <i class="fas fa-user-friends"></i>
                        <span>Employee Summary</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.reports.employees.department-wise') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.reports.employees.department-wise') ? 'active' : '' }}" style="padding-left: 4rem;">
                        <i class="fas fa-building"></i>
                        <span>Department Wise</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.reports.employees.performance') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.reports.employees.performance') ? 'active' : '' }}" style="padding-left: 4rem;">
                        <i class="fas fa-star"></i>
                        <span>Performance Report</span>
                    </a>
                </div>
                
                <!-- Attendance Reports Submenu -->
                <div class="nav-item">
                    <div class="nav-section-title" style="padding-left: 3.5rem; margin-bottom: 0.5rem; margin-top: 0.5rem;">Attendance Reports</div>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.reports.attendance') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.reports.attendance') ? 'active' : '' }}" style="padding-left: 4rem;">
                        <i class="fas fa-clock"></i>
                        <span>Attendance Overview</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.reports.attendance.daily') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.reports.attendance.daily') ? 'active' : '' }}" style="padding-left: 4rem;">
                        <i class="fas fa-calendar-day"></i>
                        <span>Daily Reports</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.reports.attendance.monthly') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.reports.attendance.monthly') ? 'active' : '' }}" style="padding-left: 4rem;">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Monthly Reports</span>
                    </a>
                </div>
                
                <!-- Payroll Reports Submenu -->
                <div class="nav-item">
                    <div class="nav-section-title" style="padding-left: 3.5rem; margin-bottom: 0.5rem; margin-top: 0.5rem;">Payroll Reports</div>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.reports.payroll') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.reports.payroll') ? 'active' : '' }}" style="padding-left: 4rem;">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>Payroll Overview</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.reports.payroll.monthly') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.reports.payroll.monthly') ? 'active' : '' }}" style="padding-left: 4rem;">
                        <i class="fas fa-calendar-check"></i>
                        <span>Monthly Payroll</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.reports.payroll.yearly') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.reports.payroll.yearly') ? 'active' : '' }}" style="padding-left: 4rem;">
                        <i class="fas fa-chart-line"></i>
                        <span>Yearly Analysis</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- System Management -->
    <div class="nav-section">
        <div class="nav-section-title">System</div>
        <div class="nav-item nav-dropdown {{ request()->routeIs('hr.system.*') ? 'show' : '' }}">
            <a href="#" class="nav-link nav-dropdown-toggle {{ request()->routeIs('hr.system.*') ? 'active' : '' }}">
                <i class="fas fa-cogs"></i>
                <span>System Management</span>
            </a>
            <div class="nav-dropdown-menu">
                <div class="nav-item">
                    <a href="{{ route('hr.system.index') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.system.index') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>System Overview</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.system.departments') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.system.departments') ? 'active' : '' }}">
                        <i class="fas fa-building"></i>
                        <span>Departments</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.system.designations') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.system.designations') ? 'active' : '' }}">
                        <i class="fas fa-user-tag"></i>
                        <span>Designations</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.system.holidays') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.system.holidays') ? 'active' : '' }}">
                        <i class="fas fa-calendar-plus"></i>
                        <span>Holidays</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.system.leave-types') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.system.leave-types') ? 'active' : '' }}">
                        <i class="fas fa-list"></i>
                        <span>Leave Types</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('hr.system.settings') }}" class="nav-link nav-dropdown-item {{ request()->routeIs('hr.system.settings') ? 'active' : '' }}">
                        <i class="fas fa-sliders-h"></i>
                        <span>Settings</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>