@extends('layouts.app')

@section('title', 'Blog - Kasiye Taye')

@section('content')
<section class="hero" style="min-height: 40vh;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center" data-aos="fade-up">
                <h1>My <span class="highlight">Blog</span></h1>
                <p class="lead text-white-50">Thoughts, tutorials, and insights about technology</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row">
            @forelse($blogs as $blog)
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up">
                <div class="project-card">
                    <div class="project-content">
                        <small class="text-primary">{{ $blog->category }}</small>
                        <h4 class="mt-2">{{ $blog->title }}</h4>
                        <p>{{ Str::limit($blog->excerpt, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small><i class="far fa-calendar-alt me-1"></i> {{ $blog->published_at ? $blog->published_at->format('M d, Y') : $blog->created_at->format('M d, Y') }}</small>
                            <small><i class="far fa-eye me-1"></i> {{ $blog->views }} views</small>
                        </div>
                        <a href="{{ route('blog.show', $blog) }}" class="btn btn-primary-custom btn-sm mt-3">Read More</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center"><p>No blog posts available yet.</p></div>
            @endforelse
        </div>
        <div class="row mt-4">{{ $blogs->links() }}</div>
    </div>
</section>
@endsection