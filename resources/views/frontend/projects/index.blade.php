@extends('layouts.app')

@section('title', 'My Projects - Kasiye Taye')

@section('content')
<section class="page-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 100px 0 60px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center" data-aos="fade-up">
                <h1 class="display-4 fw-bold text-white">My <span class="text-primary">Projects</span></h1>
                <p class="lead text-white-50">Here are some of my recent work and projects</p>
            </div>
        </div>
    </div>
</section>

<section class="section py-5">
    <div class="container">
        <div class="row">
            @forelse($projects as $project)
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="project-card h-100">
                    <div class="project-image">
                        @if($project->image && Storage::disk('public')->exists($project->image))
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}">
                        @else
                            <div class="no-image">
                                <i class="fas fa-code fa-3x"></i>
                            </div>
                        @endif
                        <div class="project-overlay">
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-light">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                    <div class="project-content">
                        <span class="project-category">{{ $project->category }}</span>
                        <h4>{{ $project->title }}</h4>
                        <p>{{ Str::limit($project->description, 100) }}</p>
                        <div class="tech-stack">
                            @foreach(explode(',', $project->technologies) as $tech)
                                <span class="tech-tag">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                <h3>No Projects Found</h3>
                <p>Check back later for new projects.</p>
            </div>
            @endforelse
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
</section>

<style>
    .page-header {
        position: relative;
        overflow: hidden;
    }
    
    .project-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .project-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .project-image {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .project-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .project-card:hover .project-image img {
        transform: scale(1.1);
    }
    
    .no-image {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: rgba(255,255,255,0.8);
    }
    
    .project-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.3s ease;
    }
    
    .project-card:hover .project-overlay {
        opacity: 1;
    }
    
    .project-overlay .btn-light {
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: 600;
    }
    
    .project-content {
        padding: 20px;
    }
    
    .project-category {
        display: inline-block;
        padding: 4px 12px;
        background: #e0e7ff;
        color: #4e73df;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
    }
    
    .project-content h4 {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .project-content p {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 15px;
    }
    
    .tech-stack {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    
    .tech-tag {
        display: inline-block;
        padding: 4px 10px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 500;
    }
    
    /* Dark mode */
    body.dark-mode .project-card {
        background: #1e293b;
    }
    
    body.dark-mode .project-content h4 {
        color: white;
    }
    
    body.dark-mode .project-content p {
        color: #94a3b8;
    }
    
    body.dark-mode .tech-tag {
        background: #334155;
        color: #cbd5e1;
    }
    
    body.dark-mode .project-category {
        background: #1e3a8a;
        color: #60a5fa;
    }
</style>
@endsection