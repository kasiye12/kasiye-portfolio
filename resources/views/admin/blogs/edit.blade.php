@extends('layouts.admin')

@section('title', 'Edit Blog Post')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Blog Post</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" value="{{ $blog->category }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Excerpt</label>
                <textarea name="excerpt" class="form-control" rows="3" required>{{ $blog->excerpt }}</textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content" class="form-control" rows="10" required>{{ $blog->content }}</textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Tags (comma separated)</label>
                <input type="text" name="tags" class="form-control" value="{{ implode(',', json_decode($blog->tags ?? '[]')) }}">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Featured Image</label>
                <input type="file" name="featured_image" class="form-control" accept="image/*">
                @if($blog->featured_image)
                    <small class="text-muted">Current image: {{ basename($blog->featured_image) }}</small>
                @endif
            </div>
            
            <div class="mb-3">
                <label class="form-check">
                    <input type="checkbox" name="is_published" class="form-check-input" {{ $blog->is_published ? 'checked' : '' }}>
                    <span class="form-check-label">Published</span>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Post</button>
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection