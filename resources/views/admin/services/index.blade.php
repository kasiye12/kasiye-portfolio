@extends('layouts.admin')

@section('title', 'Manage Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-cogs text-primary me-2"></i> Manage Services
    </h2>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Service
    </a>
</div>

<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Icon</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                    <tr>
                        <td>{{ $service->id }}</td>
                        <td><i class="{{ $service->icon }} fa-2x text-primary"></i></td>
                        <td><strong>{{ $service->title }}</strong></td>
                        <td>{{ Str::limit($service->description, 80) }}</td>
                        <td>{{ $service->order }}</td>
                        <td>
                            @if($service->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Delete" onclick="return confirm('Delete this service?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-cogs fa-3x text-muted mb-3 d-block"></i>
                            <p>No services found.</p>
                            <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">Add Service</a>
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
    {{ $services->links('pagination::bootstrap-4') }}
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