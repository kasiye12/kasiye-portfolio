@extends('layouts.admin')

@section('title', 'Manage Certifications')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-certificate text-primary me-2"></i> Manage Certifications
    </h2>
    <a href="{{ route('admin.certifications.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Certification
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
                        <th>Institution</th>
                        <th>Issue Date</th>
                        <th>Expiry Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($certifications as $cert)
                    <tr>
                        <td>{{ $cert->id }}</td>
                        <td>
                            <strong>{{ $cert->title }}</strong>
                            @if($cert->description)
                                <br><small class="text-muted">{{ Str::limit($cert->description, 50) }}</small>
                            @endif
                        </td>
                        <td>{{ $cert->institution }}</td>
                        <td>{{ $cert->issue_date->format('M d, Y') }}</td>
                        <td>
                            @if($cert->expiry_date)
                                {{ $cert->expiry_date->format('M d, Y') }}
                            @else
                                <span class="badge bg-success">No Expiry</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.certifications.edit', $cert) }}" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.certifications.destroy', $cert) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Delete" onclick="return confirm('Delete this certification?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-certificate fa-3x text-muted mb-3 d-block"></i>
                            <p>No certifications found.</p>
                            <a href="{{ route('admin.certifications.create') }}" class="btn btn-primary btn-sm">Add Certification</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SMALL PAGINATION - Fixed size -->
<div class="mt-3 d-flex justify-content-center">
    {{ $certifications->links('pagination::bootstrap-4') }}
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
    
    /* Hide previous/next text on very small screens */
    @media (max-width: 480px) {
        .page-link span:not(.sr-only) {
            display: none;
        }
        .page-link {
            padding: 5px 8px;
        }
        .page-link .fa,
        .page-link .fas {
            display: inline-block;
        }
    }
</style>
@endsection