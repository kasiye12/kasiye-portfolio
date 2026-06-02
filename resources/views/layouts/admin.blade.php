<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Kasiye Portfolio</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #4e73df;
            --primary-dark: #224abe;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fc;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100%;
            background: linear-gradient(180deg, #4e73df 0%, #224abe 100%);
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .sidebar-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-brand h3 {
            color: white;
            margin: 0;
            font-weight: 700;
        }
        
        .sidebar-brand span {
            font-size: 12px;
            color: rgba(255,255,255,0.7);
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .nav-item {
            margin: 5px 15px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .nav-link i {
            width: 25px;
            margin-right: 10px;
            font-size: 18px;
        }
        
        .nav-link:hover,
        .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        
        /* Topbar */
        .topbar {
            background: white;
            height: 60px;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .user-name {
            font-weight: 600;
        }
        
        .content-wrapper {
            padding: 30px;
        }
        
        /* Dashboard Cards */
        .dashboard-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .card-header {
            padding: 20px;
            border-bottom: 1px solid #e3e6f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: transparent;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-body {
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
        }
        
        .stat-primary .stat-icon { background: #4e73df; }
        .stat-success .stat-icon { background: #1cc88a; }
        .stat-warning .stat-icon { background: #f6c23e; }
        .stat-info .stat-icon { background: #36b9cc; }
        .stat-danger .stat-icon { background: #e74a3b; }
        .stat-secondary .stat-icon { background: #858796; }
        
        .stat-value {
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }
        
        .stat-label {
            color: #666;
            margin: 0;
            font-size: 14px;
        }
        
        /* Activity Items */
        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            border-bottom: 1px solid #e3e6f0;
            transition: background 0.3s;
        }
        
        .activity-item:hover {
            background: #f8f9fc;
        }
        
        .activity-icon {
            width: 45px;
            height: 45px;
            background: #4e73df;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .quick-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .quick-action-btn {
            padding: 12px 25px;
            background: #4e73df;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .quick-action-btn:hover {
            background: #224abe;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
        }
        
        /* ===== GLOBAL PAGINATION FIX - SMALL SIZE ===== */
        /* This makes pagination smaller on ALL admin pages */
        .pagination {
            margin: 0 !important;
            flex-wrap: wrap !important;
            gap: 4px !important;
        }
        
        .pagination .page-link {
            padding: 4px 10px !important;
            font-size: 12px !important;
            line-height: 1.4 !important;
            border-radius: 4px !important;
            color: #4e73df !important;
            background: white !important;
            border: 1px solid #e3e6f0 !important;
        }
        
        .pagination .page-link:hover {
            background: #4e73df !important;
            color: white !important;
            border-color: #4e73df !important;
        }
        
        .pagination .page-item.active .page-link {
            background: #4e73df !important;
            border-color: #4e73df !important;
            color: white !important;
        }
        
        .pagination .page-item.disabled .page-link {
            color: #adb5bd !important;
            background: #f8f9fc !important;
            border-color: #e3e6f0 !important;
        }
        
        /* Mobile view - even smaller */
        @media (max-width: 576px) {
            .pagination .page-link {
                padding: 3px 6px !important;
                font-size: 10px !important;
            }
        }
        /* ===== END PAGINATION FIX ===== */
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h3>Kasiye<span>Portfolio</span></h3>
            <span>Admin Panel</span>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-item">
                <!-- FIXED: Link to /dashboard instead of /admin -->
                <a href="/dashboard" class="nav-link {{ request()->is('dashboard') || request()->is('admin') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('admin.projects.index') }}" class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    <i class="fas fa-code"></i>
                    <span>Projects</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="fas fa-cogs"></i>
                    <span>Services</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('admin.skills.index') }}" class="nav-link {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Skills</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('admin.experiences.index') }}" class="nav-link {{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}">
                    <i class="fas fa-briefcase"></i>
                    <span>Experience</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('admin.certifications.index') }}" class="nav-link {{ request()->routeIs('admin.certifications.*') ? 'active' : '' }}">
                    <i class="fas fa-certificate"></i>
                    <span>Certifications</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('admin.galleries.index') }}" class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                    <i class="fas fa-images"></i>
                    <span>Gallery</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('admin.blogs.index') }}" class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                    <i class="fas fa-blog"></i>
                    <span>Blog Posts</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('admin.messages.index') }}" class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                </a>
            </div>
            
            <hr style="margin: 20px 15px; border-color: rgba(255,255,255,0.1);">
            
            <div class="nav-item">
                <a href="{{ route('home') }}" class="nav-link" target="_blank">
                    <i class="fas fa-globe"></i>
                    <span>View Website</span>
                </a>
            </div>
            
            <div class="nav-item">
                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                    @csrf
                    <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h5 class="mb-0">@yield('title')</h5>
            
            <div class="user-info">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=4e73df&color=fff&size=40&rounded=true" 
                     class="user-avatar" alt="Avatar">
                <div class="user-name">{{ auth()->user()->name }}</div>
            </div>
        </div>
        
        <div class="content-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
        
        // Sidebar toggle for mobile
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>
</body>
</html>