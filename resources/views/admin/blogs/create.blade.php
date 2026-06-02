@extends('layouts.admin')

@section('title', 'Create Blog Post')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Create New Blog Post</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Excerpt (Short Summary)</label>
                <textarea name="excerpt" class="form-control" rows="3" required></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Content (Full Article)</label>
                <textarea name="content" class="form-control" rows="10" required></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Tags (comma separated)</label>
                <input type="text" name="tags" class="form-control" placeholder="laravel, php, web development">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Featured Image</label>
                <input type="file" name="featured_image" class="form-control" accept="image/*">
            </div>
            
            <div class="mb-3">
                <label class="form-check">
                    <input type="checkbox" name="is_published" class="form-check-input">
                    <span class="form-check-label">Publish Immediately</span>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary">Create Post</button>
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection