<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - HRMS</title>
    
    <!-- CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary-color: #64748b;
            --success-color: #059669;  
            --warning-color: #d97706;
            --danger-color: #dc2626;
            --info-color: #0891b2;
            --light-color: #f8fafc;
            --dark-color: #0f172a;
            --sidebar-bg: #1e293b;
            --sidebar-width: 280px;
        }

        body {
           background-color: #f1f5f9;
             font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
          color: #334155;
            line-height: 1.6;
        }
       .sidebar {
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #334155 100%);
            min-height: 100vh;
            max-height: 100vh; /* Add this */
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden; /* Add this */
            display: flex; /* Add this */
            flex-direction: column; /* Add this */
        }

        .sidebar::-webkit-scrollbar {
            width: 6px; /* Make scrollbar wider */
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1); /* Add track background */
        }

        .sidebar::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.3); /* Make more visible */
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background-color: rgba(255, 255, 255, 0.5); /* Add hover effect */
        }
        
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            flex-shrink: 0; /* Prevent shrinking */
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: white;
            text-decoration: none;
            font-size: 1.25rem;
            font-weight: 700;
        }
        .sidebar-nav {
            padding: 0;
            list-style: none;
            margin: 20px 0 20px 0; /* Add bottom margin */
            flex: 1; /* Allow to grow */
            overflow-y: auto; /* Add scrolling to nav itself */
        }
        
        .sidebar-nav .nav-item {
            margin: 5px 15px 10px 15px; /* Add more bottom margin */
        }
        
        .sidebar-nav .nav-link {
            color: #cbd5e1;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            font-weight: 500;
            border-left: 3px solid transparent;
        }
        
        .sidebar-nav .nav-link:hover {
            background-color: rgba(255,255,255,0.05);
            color: white;
            border-left-color: var(--primary-color);
            transform: translateX(5px);
        }
        
        .sidebar-nav .nav-link.active {
            background-color: rgba(37, 99, 235, 0.1);
            color: white;
            border-left-color: var(--primary-color);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .sidebar-nav .nav-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .sidebar ul, .sidebar li {
            list-style: none !important;
        }
        
        /* Dropdown submenu styles */
        .nav-submenu {
            list-style: none !important;
            padding: 0;
            margin: 0;
            background-color: rgba(0,0,0,0.1);
            border-radius: 8px;
            margin-top: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-sublink {
            display: block;
            color: rgba(203, 213, 225, 0.8);
            padding: 10px 20px 10px 40px;
            text-decoration: none;
            border-radius: 6px;
            margin: 2px 10px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .nav-sublink:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
            text-decoration: none;
            transform: translateX(3px);
        }
        
        .nav-sublink.active {
            background-color: rgba(37, 99, 235, 0.15);
            color: white;
        }
        
        .dropdown-toggle i {
            transition: transform 0.3s ease;
        }
        
        .dropdown-toggle[aria-expanded="true"] i {
            transform: rotate(180deg);
        }
        
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            background-color: #f1f5f9;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            padding: 15px 30px;
            margin-bottom: 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .navbar-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-color);
            margin: 0;
        }
        
        .navbar-search .search-input:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 4px 20px rgba(37, 99, 235, 0.15) !important;
            outline: none;
        }

        .search-btn {
            background: var(--primary-color) !important;
        }

        .search-btn:hover {
            background: var(--primary-dark) !important;
            transform: translateY(-50%) scale(1.05);
        }

        /* Notification Styles */
        .notification-dropdown {
            position: relative;
        }

        .notification-btn {
            background: none;
            border: none;
            color: var(--secondary-color);
            font-size: 1.3rem;
            padding: 10px;
            border-radius: 50%;
            transition: all 0.3s ease;
            position: relative;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-btn:hover {
            background-color: #f1f5f9;
            color: var(--primary-color);
            transform: scale(1.05);
        }

        .notification-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.65rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .notification-dropdown-menu {
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            border-radius: 15px;
            padding: 0;
            margin-top: 15px;
            min-width: 380px;
            max-height: 500px;
            overflow-y: auto;
        }

        .notification-header {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
            color: white;
            border-radius: 15px 15px 0 0;
        }

        .notification-header h6 {
            margin: 0;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .notification-item {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.3s ease;
            display: flex;
            align-items: flex-start;
            text-decoration: none;
            color: inherit;
        }

        .notification-item:hover {
            background-color: #f8fafc;
            text-decoration: none;
            color: inherit;
        }

        .notification-item:last-child {
            border-bottom: none;
            border-radius: 0 0 15px 15px;
        }

        .notification-item.unread {
            background-color: rgba(37, 99, 235, 0.02);
            border-left: 3px solid var(--primary-color);
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
            font-size: 1.1rem;
            color: white;
        }

        .notification-icon.employee {
            background: linear-gradient(135deg, var(--success-color), #10b981);
        }

        .notification-icon.attendance {
            background: linear-gradient(135deg, var(--info-color), #06b6d4);
        }

        .notification-icon.leave {
            background: linear-gradient(135deg, var(--warning-color), #f59e0b);
        }

        .notification-icon.payroll {
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
        }

        .notification-content {
            flex: 1;
        }

        .notification-title {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 4px;
            font-size: 0.9rem;
            line-height: 1.3;
        }

        .notification-message {
            color: var(--secondary-color);
            font-size: 0.85rem;
            line-height: 1.4;
            margin-bottom: 5px;
        }

        .notification-time {
            font-size: 0.75rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .notification-footer {
            padding: 15px 20px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 0 0 15px 15px;
        }

        .notification-footer a {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .notification-footer a:hover {
            color: var(--primary-dark);
        }

        .notification-empty {
            padding: 40px 20px;
            text-align: center;
            color: var(--secondary-color);
        }

        .notification-empty i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #cbd5e1;
        }

        @media (max-width: 768px) {
            .navbar-search {
                margin-top: 15px;
            }
            
            .notification-dropdown-menu {
                min-width: 320px;
                margin-top: 10px;
            }
        }
        
        .user-dropdown {
            display: flex;
            align-items: center;
            color: var(--dark-color);
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 50px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .user-dropdown:hover {
            color: var(--primary-color);
            background-color: #f1f5f9;
            border-color: #e2e8f0;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            border: 2px solid #e2e8f0;
        }
        
        .user-name {
            font-weight: 600;
            margin-right: 8px;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 15px;
            padding: 10px;
            margin-top: 10px;
        }
        
        .dropdown-item {
            padding: 10px 15px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background-color: #f1f5f9;
        }
        
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--dark-color);
            font-size: 1.5rem;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .mobile-toggle:hover {
            background-color: #f1f5f9;
        }
        
        /* Content area styling to remove gaps */
        .content-wrapper {
            padding: 30px;
            margin: 0;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar.active {
                width: 280px;
            }
            
            .mobile-toggle {
                display: block;
            }
            
            .navbar {
                padding: 15px 20px;
            }
            
            .content-wrapper {
                padding: 20px;
            }
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        .sidebar-overlay.active {
            display: block;
        }
        
        /* Custom gradient classes for dashboard cards */
        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--info-color) 100%) !important;
            color: white !important;
        }
        
        .bg-gradient-primary * {
            color: white !important;
        }
        
        .bg-gradient-success {
            background: linear-gradient(135deg, var(--success-color) 0%, #10b981 100%) !important;
            color: white !important;
        }
        
        .bg-gradient-warning {
            background: linear-gradient(135deg, var(--warning-color) 0%, #f59e0b 100%) !important;
            color: white !important;
        }
        
        .bg-gradient-danger {
            background: linear-gradient(135deg, var(--danger-color) 0%, #ef4444 100%) !important;
            color: white !important;
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, var(--info-color) 0%, #06b6d4 100%) !important;
            color: white !important;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 0.75rem 0.75rem 0 0 !important;
            padding: 1.25rem 1.5rem;
        }

        .card-title {
            margin: 0;
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--dark-color);
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }

        .btn-warning {
            background-color: var(--warning-color);
            border-color: var(--warning-color);
        }

        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
        }

        .btn-info {
            background-color: var(--info-color);
            border-color: var(--info-color);
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Sidebar Overlay for Mobile -->
   <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                <i class="fas fa-building"></i>
                HRMS Admin
            </a>
        </div>
        
        <nav class="sidebar-nav">
            <ul class="nav-menu">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                
                <!-- Companies -->
                <li class="nav-item">
                    <a href="{{ route('admin.companies.index') }}" class="nav-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}">
                        <i class="fas fa-building"></i> Companies
                    </a>
                </li>
                
                <!-- Departments -->
                <li class="nav-item">
                    <a href="{{ route('admin.departments.index') }}" class="nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
                        <i class="fas fa-sitemap"></i> Departments
                    </a>
                </li>
                
                <!-- Designations -->
                <li class="nav-item">
                    <a href="{{ route('admin.designations.index') }}" class="nav-link {{ request()->routeIs('admin.designations.*') ? 'active' : '' }}">
                        <i class="fas fa-user-tie"></i> Designations
                    </a>
                </li>
                
                <!-- Employees -->
                <li class="nav-item">
                    <a href="{{ route('admin.employees.index') }}" class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Employees
                    </a>
                </li>

                <!-- Attendance -->
                <li class="nav-item">
                    <a href="{{ route('admin.attendance.index') }}" class="nav-link {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i> Attendance
                    </a>
                </li>
        
                <!-- Leaves -->
                <li class="nav-item">
                    <a href="{{ route('admin.leaves.index') }}" class="nav-link {{ request()->routeIs('admin.leaves.*') ? 'active' : '' }}">
                        <i class="fas fa-plane"></i> Leaves
                    </a>
                </li>
                
                <!-- Payrolls -->
                <li class="nav-item">
                    <a href="{{ route('admin.payrolls.index') }}" class="nav-link {{ request()->routeIs('admin.payrolls.*') ? 'active' : '' }}">
                        <i class="fas fa-money-bill-wave"></i> Payrolls
                    </a>
                </li>
                
                <!-- Salaries -->
                <li class="nav-item">
                    <a href="{{ route('admin.salaries.index') }}" class="nav-link {{ request()->routeIs('admin.salaries.*') ? 'active' : '' }}">
                        <i class="fas fa-calculator"></i> Salaries
                    </a>
                </li>
                
                <!-- Payments -->
                <li class="nav-item">
                    <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                        <i class="fas fa-credit-card"></i> Payments
                    </a>
                </li>
                
                <!-- Reports Section with Dropdown -->
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" 
                       data-bs-toggle="collapse" data-bs-target="#reportsMenu" aria-expanded="false" role="button">
                        <i class="fas fa-chart-bar"></i> Reports
                        <i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}" id="reportsMenu">
                        <ul class="nav-submenu">
                            <li>
                                <a href="{{ route('admin.reports.index') }}" 
                                   class="nav-sublink {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
                                    <i class="fas fa-chart-line"></i> All Reports
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.reports.employee') }}" 
                                   class="nav-sublink {{ request()->routeIs('admin.reports.employee') ? 'active' : '' }}">
                                    <i class="fas fa-users"></i> Employee Reports
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.reports.attendance') }}" 
                                   class="nav-sublink {{ request()->routeIs('admin.reports.attendance') ? 'active' : '' }}">
                                    <i class="fas fa-calendar-check"></i> Attendance Reports
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.reports.payroll') }}" 
                                   class="nav-sublink {{ request()->routeIs('admin.reports.payroll') ? 'active' : '' }}">
                                    <i class="fas fa-money-bill-wave"></i> Payroll Reports
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.reports.leaves') }}"
                                   class="nav-sublink {{ request()->routeIs('admin.reports.leaves') ? 'active' : '' }}">
                                    <i class="fas fa-plane"></i> Leave Reports
                                </a>
                            <li>
                                <a href="{{ route('admin.reports.payroll') }}"
                                   class="nav-sublink {{ request()->routeIs('admin.reports.payroll') ? 'active' : '' }}">
                                    <i class="fas fa-money-bill-wave"></i> Payment Reports
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </nav>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="container-fluid">
                <div class="row w-100 align-items-center">
                    <!-- Mobile Toggle + Title -->
                    <div class="col-lg-2 col-md-3 col-4">
                        <div class="d-flex align-items-center">
                            <button class="mobile-toggle me-3" id="mobileToggle">
                                <i class="fas fa-bars"></i>
                            </button>
                            <h1 class="navbar-title d-none d-md-block">@yield('page-title', 'Dashboard')</h1>
                        </div>
                    </div>
                    
                   <!-- Centered Search Bar -->
                    <div class="col-lg-6 col-md-4 col-12 order-3 order-md-2">
                        <div class="navbar-search position-relative mx-auto" style="max-width: 500px;">
                            <form class="d-flex position-relative" role="search" method="GET">
                                <input 
                                    class="form-control search-input w-100" 
                                    type="search" 
                                    name="q"
                                    placeholder="Search employees, departments, reports..." 
                                    aria-label="Search"
                                    style="border: 2px solid #e2e8f0; border-radius: 50px; padding: 12px 50px 12px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);"
                                >
                                <button class="btn search-btn position-absolute" type="button" style="right: 5px; top: 50%; transform: translateY(-50%); border: none; border-radius: 50%; width: 40px; height: 40px; color: white;">
                                    <i class="fas fa-search"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Notifications + User Dropdown -->
                    <div class="col-lg-4 col-md-5 col-8 order-2 order-md-3">
                        <div class="d-flex justify-content-end align-items-center gap-2">
                            <!-- Notification Dropdown -->
                            <div class="notification-dropdown dropdown">
                                <button class="notification-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-bell"></i>
                                    <span class="notification-badge" id="notificationBadge">3</span>
                                </button>
                                <div class="dropdown-menu notification-dropdown-menu dropdown-menu-end">
                                    <div class="notification-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-bell me-2"></i>Notifications
                                        </h6>
                                    </div>
                                    <div class="notification-list" id="notificationList">
                                        <!-- Sample notifications - replace with dynamic content -->
                                        <a href="#" class="notification-item unread">
                                            <div class="notification-icon employee">
                                                <i class="fas fa-user-plus"></i>
                                            </div>
                                            <div class="notification-content">
                                                <div class="notification-title">New Employee Added</div>
                                                <div class="notification-message">HR Manager John Doe added a new employee "Alice Smith" to Marketing Department</div>
                                                <div class="notification-time">2 minutes ago</div>
                                            </div>
                                        </a>
                                        
                                        <a href="#" class="notification-item unread">
                                            <div class="notification-icon leave">
                                                <i class="fas fa-calendar-times"></i>
                                            </div>
                                            <div class="notification-content">
                                                <div class="notification-title">Leave Request Pending</div>
                                                <div class="notification-message">Employee Bob Johnson has requested 3 days leave starting tomorrow</div>
                                                <div class="notification-time">15 minutes ago</div>
                                            </div>
                                        </a>
                                        
                                        <a href="#" class="notification-item unread">
                                            <div class="notification-icon payroll">
                                                <i class="fas fa-money-check-alt"></i>
                                            </div>
                                            <div class="notification-content">
                                                <div class="notification-title">Payroll Generated</div>
                                                <div class="notification-message">Monthly payroll for December 2024 has been generated successfully</div>
                                                <div class="notification-time">1 hour ago</div>
                                            </div>
                                        </a>
                                        
                                        <a href="#" class="notification-item">
                                            <div class="notification-icon attendance">
                                                <i class="fas fa-clock"></i>
                                            </div>
                                            <div class="notification-content">
                                                <div class="notification-title">Attendance Alert</div>
                                                <div class="notification-message">5 employees have been absent for 2 consecutive days</div>
                                                <div class="notification-time">3 hours ago</div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="notification-footer">
                                        <a href="{{ route('admin.notifications.index') ?? '#' }}">View All Notifications</a>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- User Dropdown -->
                            <div class="dropdown">
                                <a class="user-dropdown dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=2563eb&color=fff" alt="Avatar" class="user-avatar">
                                    <span class="user-name d-none d-sm-inline">{{ auth()->user()->name }}</span>
                                    <i class="fas fa-chevron-down"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fas fa-user me-2"></i>Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fas fa-cog me-2"></i>Settings
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.getElementById('mobileToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            if (mobileToggle) {
                mobileToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                    sidebarOverlay.classList.toggle('active');
                });
            }
            
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function() {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                });
            }
            
            // Close sidebar when clicking on nav links in mobile
            const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
            navLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('active');
                        sidebarOverlay.classList.remove('active');
                    }
                });
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                }
            });
            
            // Custom dropdown toggle for Reports
            const reportToggle = document.querySelector('[data-bs-target="#reportsMenu"]');
            const reportsMenu = document.getElementById('reportsMenu');
            
            if (reportToggle && reportsMenu) {
                const chevronIcon = reportToggle.querySelector('i.fa-chevron-down');
                
                reportToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Toggle the collapse
                    const isExpanded = reportsMenu.classList.contains('show');
                    
                    if (isExpanded) {
                        reportsMenu.classList.remove('show');
                        reportToggle.setAttribute('aria-expanded', 'false');
                        if (chevronIcon) {
                            chevronIcon.style.transform = 'rotate(0deg)';
                        }
                    } else {
                        reportsMenu.classList.add('show');
                        reportToggle.setAttribute('aria-expanded', 'true');
                        if (chevronIcon) {
                            chevronIcon.style.transform = 'rotate(180deg)';
                        }
                    }
                });
            }

            // Notification functionality
            const notificationItems = document.querySelectorAll('.notification-item');
            const notificationBadge = document.getElementById('notificationBadge');
            
            // Mark notification as read when clicked
            notificationItems.forEach(function(item) {
                item.addEventListener('click', function(e) {
                    if (this.classList.contains('unread')) {
                        this.classList.remove('unread');
                        updateNotificationBadge();
                    }
                });
            });
            
            // Update notification badge count
            function updateNotificationBadge() {
                const unreadCount = document.querySelectorAll('.notification-item.unread').length;
                if (unreadCount > 0) {
                    notificationBadge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                    notificationBadge.style.display = 'flex';
                } else {
                    notificationBadge.style.display = 'none';
                }
            }
            
            // Initialize notification badge
            updateNotificationBadge();
            
            // Auto-refresh notifications every 30 seconds (optional)
            setInterval(function() {
                // You can implement AJAX call here to fetch new notifications
                // fetchNewNotifications();
            }, 30000);
            
            // Sample function to add new notification (you can call this from your backend)
            window.addNotification = function(type, title, message, time = 'Just now') {
                const notificationList = document.getElementById('notificationList');
                const iconClasses = {
                    'employee': 'fas fa-user-plus',
                    'attendance': 'fas fa-clock',
                    'leave': 'fas fa-calendar-times',
                    'payroll': 'fas fa-money-check-alt'
                };
                
                const newNotification = document.createElement('a');
                newNotification.href = '#';
                newNotification.className = 'notification-item unread';
                newNotification.innerHTML = `
                    <div class="notification-icon ${type}">
                        <i class="${iconClasses[type] || 'fas fa-info-circle'}"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title">${title}</div>
                        <div class="notification-message">${message}</div>
                        <div class="notification-time">${time}</div>
                    </div>
                `;
                
                // Add click event to new notification
                newNotification.addEventListener('click', function(e) {
                    if (this.classList.contains('unread')) {
                        this.classList.remove('unread');
                        updateNotificationBadge();
                    }
                });
                
                // Insert at the beginning of the list
                notificationList.insertBefore(newNotification, notificationList.firstChild);
                
                // Update badge
                updateNotificationBadge();
                
                // Optional: Show a toast notification
                showToastNotification(title, message);
            };
            
            // Toast notification function
            function showToastNotification(title, message) {
                // You can implement a toast notification here
                // For now, we'll just log it
                console.log(`New notification: ${title} - ${message}`);
            }
        });

        // Function to fetch notifications via AJAX (implement as needed)
        function fetchNewNotifications() {
            fetch('/admin/notifications/latest', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                // Process new notifications
                data.notifications?.forEach(notification => {
                    addNotification(
                        notification.type,
                        notification.title,
                        notification.message,
                        notification.time
                    );
                });
            })
            .catch(error => {
                console.error('Error fetching notifications:', error);
            });
        }
    </script>
    
    @yield('scripts')
</body>
</html>