@extends('layouts.admin')

@section('title', 'Edit Gallery Image')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Gallery Image</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ $gallery->title }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    <option value="Projects" {{ $gallery->category == 'Projects' ? 'selected' : '' }}>Projects</option>
                    <option value="CCTV Installation" {{ $gallery->category == 'CCTV Installation' ? 'selected' : '' }}>CCTV Installation</option>
                    <option value="Network Setup" {{ $gallery->category == 'Network Setup' ? 'selected' : '' }}>Network Setup</option>
                    <option value="Design Work" {{ $gallery->category == 'Design Work' ? 'selected' : '' }}>Design Work</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ $gallery->description }}</textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">New Image (optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            
            <button type="submit" class="btn btn-primary">Update Image</button>
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection