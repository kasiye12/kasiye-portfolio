@extends('layouts.admin')

@section('title', 'Add Gallery Image')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Add New Gallery Image</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    <option value="Projects">Projects</option>
                    <option value="CCTV Installation">CCTV Installation</option>
                    <option value="Network Setup">Network Setup</option>
                    <option value="Design Work">Design Work</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control" required accept="image/*">
            </div>
            
            <button type="submit" class="btn btn-primary">Upload Image</button>
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection