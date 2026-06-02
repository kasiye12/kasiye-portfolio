@extends('layouts.admin')

@section('title', 'Manage Gallery')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gallery</h2>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">+ Add New Image</a>
</div>

<div class="row">
    @forelse($galleries as $gallery)
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-image fa-3x text-primary mb-3"></i>
                <h5>{{ $gallery->title }}</h5>
                <p class="text-muted">{{ $gallery->category }}</p>
                <div class="btn-group">
                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this image?')">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">No images in gallery yet.</div>
    </div>
    @endforelse
</div>

{{ $galleries->links() }}

<style>
    /* Small pagination */
    .pagination {
        margin: 0 !important;
        flex-wrap: wrap !important;
        gap: 4px !important;
    }
    
    .pagination .page-link {
        padding: 4px 10px !important;
        font-size: 12px !important;
        line-height: 1.4 !important;
        border-radius: 4px !important;
        color: #4e73df !important;
        background: white !important;
        border: 1px solid #e3e6f0 !important;
    }
    
    .pagination .page-link:hover {
        background: #4e73df !important;
        color: white !important;
        border-color: #4e73df !important;
    }
    
    .pagination .page-item.active .page-link {
        background: #4e73df !important;
        border-color: #4e73df !important;
        color: white !important;
    }
    
    .pagination .page-item.disabled .page-link {
        color: #adb5bd !important;
        background: #f8f9fc !important;
    }
    
    @media (max-width: 576px) {
        .pagination .page-link {
            padding: 3px 6px !important;
            font-size: 10px !important;
        }
    }
</style>
@endsection
