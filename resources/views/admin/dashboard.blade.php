@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="welcome-card">
            <h3>Welcome back, {{ auth()->user()->name }}! 👋</h3>
            <p class="mb-0 text-muted">Here's what's happening with your portfolio today.</p>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="stat-card bg-primary">
            <div class="stat-body">
                <div class="stat-icon">
                    <i class="fas fa-code"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ $totalProjects }}</h3>
                    <p class="stat-label">Total Projects</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card bg-success">
            <div class="stat-body">
                <div class="stat-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ $totalServices }}</h3>
                    <p class="stat-label">Services</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card bg-warning">
            <div class="stat-body">
                <div class="stat-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ $unreadMessages }}</h3>
                    <p class="stat-label">Unread Messages</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card bg-info">
            <div class="stat-body">
                <div class="stat-icon">
                    <i class="fas fa-blog"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ $totalBlogs }}</h3>
                    <p class="stat-label">Blog Posts</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Second Row of Stats -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="stat-card bg-secondary">
            <div class="stat-body">
                <div class="stat-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ $totalCertifications }}</h3>
                    <p class="stat-label">Certifications</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card bg-dark">
            <div class="stat-body">
                <div class="stat-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ $totalExperiences }}</h3>
                    <p class="stat-label">Work Experience</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card bg-purple">
            <div class="stat-body">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ $totalSkills }}</h3>
                    <p class="stat-label">Skills</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card bg-danger">
            <div class="stat-body">
                <div class="stat-icon">
                    <i class="fas fa-images"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ $totalGalleries }}</h3>
                    <p class="stat-label">Gallery Items</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="mb-0">Recent Projects</h5>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentProjects as $project)
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <div class="activity-content">
                        <h6 class="mb-0">{{ $project->title }}</h6>
                        <small class="text-muted">{{ $project->category }} • {{ $project->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                @empty
                <div class="text-center p-4">No projects yet.</div>
                @endforelse
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="mb-0">Recent Messages</h5>
                <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentMessages as $message)
                <div class="activity-item {{ !$message->is_read ? 'unread' : '' }}">
                    <div class="activity-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="activity-content">
                        <h6 class="mb-0">{{ $message->name }}</h6>
                        <small class="text-muted">{{ $message->subject }} • {{ $message->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                @empty
                <div class="text-center p-4">No messages yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="dashboard-card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="quick-actions">
                    <a href="{{ route('admin.projects.create') }}" class="quick-action-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add Project</span>
                    </a>
                    <a href="{{ route('admin.services.create') }}" class="quick-action-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add Service</span>
                    </a>
                    <a href="{{ route('admin.skills.create') }}" class="quick-action-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add Skill</span>
                    </a>
                    <a href="{{ route('admin.blogs.create') }}" class="quick-action-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Write Blog</span>
                    </a>
                    <a href="{{ route('admin.galleries.create') }}" class="quick-action-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Upload Image</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.welcome-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 25px;
    border-radius: 15px;
    color: white;
}

.stat-card {
    border-radius: 15px;
    padding: 20px;
    color: white;
    transition: transform 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-body {
    display: flex;
    align-items: center;
    gap: 20px;
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.stat-value {
    font-size: 32px;
    font-weight: bold;
    margin: 0;
}

.stat-label {
    margin: 0;
    opacity: 0.9;
}

.dashboard-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
}

.card-header {
    padding: 20px;
    border-bottom: 1px solid #e3e6f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: transparent;
}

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

.activity-item.unread {
    background: #e8f0fe;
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

.bg-purple {
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.bg-secondary {
    background: linear-gradient(135deg, #6c757d, #495057);
}

.dark-mode .dashboard-card {
    background: #1a1a2e;
    color: white;
}

.dark-mode .activity-item {
    border-bottom-color: #2d2d4a;
}

.dark-mode .activity-item:hover {
    background: #16213e;
}
</style>
@endsection