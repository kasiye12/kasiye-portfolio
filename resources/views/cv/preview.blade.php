@extends('layouts.app')

@section('title', 'CV Preview')

@section('content')
<section style="padding: 100px 0 60px; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold text-white">CV Preview</h1>
                <p class="lead text-white-50">Review your professional CV before downloading</p>
                <div class="mt-4">
                    <a href="{{ route('cv.download') }}" class="btn btn-primary-custom">
                        <i class="fas fa-download me-2"></i>Download PDF
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-light ms-3">
                        <i class="fas fa-arrow-left me-2"></i>Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="cv-preview">
                    <iframe src="{{ route('cv.download') }}" style="width: 100%; height: 80vh; border: none; border-radius: 15px;"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection