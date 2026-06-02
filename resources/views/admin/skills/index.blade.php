@extends('layouts.admin')

@section('title', 'Manage Skills')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-chart-line text-primary me-2"></i> Manage Skills
    </h2>
    <a href="{{ route('admin.skills.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Skill
    </a>
</div>

<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Skill Name</th>
                        <th>Category</th>
                        <th>Percentage</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($skills as $skill)
                    <tr>
                        <td>{{ $skill->id }}</td>
                        <td><strong>{{ $skill->skill_name }}</strong></td>
                        <td>
                            @php
                                $categoryLabels = [
                                    'development' => 'Software Development',
                                    'design' => 'Graphics Design',
                                    'networking' => 'Networking',
                                    'sysadmin' => 'System Administration',
                                    'cctv' => 'CCTV & Security'
                                ];
                            @endphp
                            <span class="badge bg-info">{{ $categoryLabels[$skill->category] ?? $skill->category }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar bg-primary" style="width: {{ $skill->percentage }}%;"></div>
                                </div>
                                <span class="ms-2 small fw-bold">{{ $skill->percentage }}%</span>
                            </div>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.skills.edit', $skill) }}" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Delete" onclick="return confirm('Delete this skill?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3 d-block"></i>
                            <p>No skills found.</p>
                            <a href="{{ route('admin.skills.create') }}" class="btn btn-primary btn-sm">Add Skill</a>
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
    {{ $skills->links('pagination::bootstrap-4') }}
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