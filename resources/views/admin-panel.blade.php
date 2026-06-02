<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - Kasiye Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 bg-dark text-white min-vh-100 p-3">
                <h4 class="mb-4">Kasiye Portfolio</h4>
                <hr>
                <nav class="nav flex-column">
                    <a class="nav-link text-white py-2" href="/admin-panel">
                        <i class="fas fa-dashboard me-2"></i> Dashboard
                    </a>
                    <a class="nav-link text-white py-2" href="/admin-panel/projects">
                        <i class="fas fa-code me-2"></i> Projects
                    </a>
                    <a class="nav-link text-white py-2" href="/admin-panel/services">
                        <i class="fas fa-cogs me-2"></i> Services
                    </a>
                    <a class="nav-link text-white py-2" href="/admin-panel/skills">
                        <i class="fas fa-chart-line me-2"></i> Skills
                    </a>
                    <a class="nav-link text-white py-2" href="/admin-panel/messages">
                        <i class="fas fa-envelope me-2"></i> Messages
                    </a>
                    <hr>
                    <a class="nav-link text-white py-2" href="/">
                        <i class="fas fa-globe me-2"></i> View Site
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4">
                <div class="alert alert-success">
                    <h3>Welcome, {{ auth()->user()->name }}! 👋</h3>
                    <p>This is your admin panel. You can manage your portfolio from here.</p>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row mt-4">
                    <div class="col-md-3 mb-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Projects</h5>
                                <h2 class="mb-0">{{ \App\Models\Project::count() }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Services</h5>
                                <h2 class="mb-0">{{ \App\Models\Service::count() }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5 class="card-title">Unread Messages</h5>
                                <h2 class="mb-0">{{ \App\Models\Message::where('is_read', false)->count() }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Blog Posts</h5>
                                <h2 class="mb-0">{{ \App\Models\Blog::count() }}</h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <a href="/admin-panel/projects/create" class="btn btn-primary m-1">
                                    <i class="fas fa-plus"></i> Add Project
                                </a>
                                <a href="/admin-panel/services/create" class="btn btn-success m-1">
                                    <i class="fas fa-plus"></i> Add Service
                                </a>
                                <a href="/admin-panel/skills/create" class="btn btn-info m-1">
                                    <i class="fas fa-plus"></i> Add Skill
                                </a>
                                <a href="/admin-panel/blogs/create" class="btn btn-warning m-1">
                                    <i class="fas fa-plus"></i> Write Blog
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>