@extends('layouts.app')

@section('title', $project->title . ' - Kasiye Taye')

@section('content')
<!-- Hero Section -->
<section class="page-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 100px 0 60px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center" data-aos="fade-up">
                <h1 class="display-4 fw-bold text-white">{{ $project->title }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mt-3">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-white-50 text-decoration-none">Projects</a></li>
                        <li class="breadcrumb-item active text-white">{{ $project->title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Project Details Section -->
<section class="section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Project Image -->
                @if($project->image && Storage::disk('public')->exists($project->image))
                <div class="project-image-large mb-4" data-aos="fade-up">
                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="img-fluid rounded-4 shadow-lg w-100">
                </div>
                @endif
                
                <!-- Project Info Card -->
                <div class="project-info-card bg-white rounded-4 shadow-sm p-4 mb-4" data-aos="fade-up">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="fas fa-folder-open text-primary me-2"></i>
                                <strong>Category:</strong>
                                <span class="badge bg-primary ms-2">{{ $project->category }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="fas fa-calendar-alt text-primary me-2"></i>
                                <strong>Completion Date:</strong>
                                <span>{{ $project->completion_date->format('F Y') }}</span>
                            </div>
                        </div>
                        @if($project->project_url)
                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="fas fa-external-link-alt text-primary me-2"></i>
                                <strong>Live Demo:</strong>
                                <a href="{{ $project->project_url }}" target="_blank" class="text-primary">{{ $project->project_url }}</a>
                            </div>
                        </div>
                        @endif
                        @if($project->github_url)
                        <div class="col-md-6">
                            <div class="info-item">
                                <i class="fab fa-github text-primary me-2"></i>
                                <strong>GitHub:</strong>
                                <a href="{{ $project->github_url }}" target="_blank" class="text-primary">{{ Str::limit($project->github_url, 30) }}</a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Project Description -->
                <div class="project-description bg-white rounded-4 shadow-sm p-4 mb-4" data-aos="fade-up">
                    <h3 class="mb-4">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        Project Description
                    </h3>
                    <p class="lead text-muted">{{ $project->description }}</p>
                </div>
                
                <!-- Technologies Used -->
                <div class="project-technologies bg-white rounded-4 shadow-sm p-4 mb-4" data-aos="fade-up">
                    <h3 class="mb-4">
                        <i class="fas fa-code text-primary me-2"></i>
                        Technologies Used
                    </h3>
                    <div class="tech-stack">
                        @foreach(explode(',', $project->technologies) as $tech)
                            <span class="tech-badge">{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="project-actions text-center" data-aos="fade-up">
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-primary btn-lg px-4 me-3">
                        <i class="fas fa-arrow-left me-2"></i>Back to Projects
                    </a>
                    <a href="#contact" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-envelope me-2"></i>Contact Me
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .page-header {
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        opacity: 0.3;
    }
    
    .project-image-large {
        overflow: hidden;
        border-radius: 20px;
    }
    
    .project-image-large img {
        transition: transform 0.5s ease;
    }
    
    .project-image-large:hover img {
        transform: scale(1.02);
    }
    
    .project-info-card {
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .project-info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }
    
    .info-item {
        font-size: 1rem;
        color: #4a5568;
    }
    
    .project-description p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4a5568;
    }
    
    .tech-badge {
        display: inline-block;
        padding: 8px 18px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 500;
        margin: 5px;
        transition: all 0.3s ease;
    }
    
    .tech-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    
    .btn-outline-primary {
        border: 2px solid #4e73df;
        color: #4e73df;
        border-radius: 50px;
        font-weight: 600;
    }
    
    .btn-outline-primary:hover {
        background: #4e73df;
        color: white;
        transform: translateY(-2px);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        border: none;
        border-radius: 50px;
        font-weight: 600;
        padding: 12px 30px;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(78, 115, 223, 0.4);
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255,255,255,0.5);
    }
    
    @media (max-width: 768px) {
        .info-item {
            font-size: 0.9rem;
        }
        
        .project-description p {
            font-size: 1rem;
        }
        
        .btn-lg {
            padding: 10px 20px;
            font-size: 0.9rem;
        }
    }
</style>

@push('styles')
<style>
    /* Dark mode adjustments */
    body.dark-mode .project-info-card,
    body.dark-mode .project-description,
    body.dark-mode .project-technologies {
        background: #1a1a2e !important;
        color: white !important;
    }
    
    body.dark-mode .info-item {
        color: #cbd5e1;
    }
    
    body.dark-mode .project-description p {
        color: #cbd5e1;
    }
</style>
@endpush
@endsection