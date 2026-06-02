@extends('layouts.admin')

@section('title', 'Manage Blog Posts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-blog text-primary me-2"></i> Manage Blog Posts
    </h2>
    <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create New Post
    </a>
</div>

<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                    <tr>
                        <td>{{ $blog->id }}</td>
                        <td>
                            <strong>{{ Str::limit($blog->title, 50) }}</strong>
                            <br>
                            <small class="text-muted">{{ Str::limit($blog->excerpt, 60) }}</small>
                        </td>
                        <td><span class="badge bg-info">{{ $blog->category }}</span></td>
                        <td>
                            @if($blog->is_published)
                                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Published</span>
                            @else
                                <span class="badge bg-warning"><i class="fas fa-edit"></i> Draft</span>
                            @endif
                        </td>
                        <td><i class="fas fa-eye text-muted me-1"></i> {{ $blog->views }}</td>
                        <td>{{ $blog->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Delete" onclick="return confirm('Delete this post?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <a href="{{ route('blog.show', $blog) }}" class="btn btn-info" title="View" target="_blank">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-blog fa-3x text-muted mb-3 d-block"></i>
                            <p>No blog posts found.</p>
                            <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-sm">Create New Post</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SMALL PAGINATION -->
<div class="mt-3 d-flex justify-content-center">
    {{ $blogs->links('pagination::bootstrap-4') }}
</div>

<style>
    /* Small pagination styling */
    .pagination {
        margin: 0;
        flex-wrap: wrap;
        gap: 4px;
    }
    
    .page-item {
        margin: 0;
    }
    
    .page-link {
        padding: 5px 10px;
        font-size: 12px;
        line-height: 1.4;
        border-radius: 4px !important;
        color: #4e73df;
        background: white;
        border: 1px solid #e3e6f0;
    }
    
    .page-link:hover {
        background-color: #4e73df;
        color: white;
        border-color: #4e73df;
    }
    
    .page-item.active .page-link {
        background-color: #4e73df;
        border-color: #4e73df;
        color: white;
    }
    
    .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
        border-color: #dee2e6;
    }
    
    @media (max-width: 480px) {
        .page-link {
            padding: 5px 8px;
        }
    }
</style>
@endsection