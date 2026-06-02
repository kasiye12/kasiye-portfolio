@extends('layouts.app')

@section('title', $blog->title)

@section('content')
<section class="hero" style="min-height: 40vh;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center" data-aos="fade-up">
                <h1>{{ $blog->title }}</h1>
                <p class="lead text-white-50">{{ $blog->category }}</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="project-card">
                    <div class="project-content">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="badge bg-primary">{{ $blog->category }}</span>
                            <div>
                                <small><i class="far fa-calendar-alt me-1"></i> {{ $blog->published_at ? $blog->published_at->format('F d, Y') : $blog->created_at->format('F d, Y') }}</small>
                                <small class="ms-3"><i class="far fa-eye me-1"></i> {{ $blog->views }} views</small>
                            </div>
                        </div>
                        <div class="blog-content">{!! nl2br(e($blog->content)) !!}</div>
                        <div class="text-center mt-5"><a href="{{ route('blog.index') }}" class="btn btn-outline-custom">Back to Blog</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection