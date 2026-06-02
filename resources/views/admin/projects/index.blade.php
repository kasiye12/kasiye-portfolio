@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-code text-primary me-2"></i> Manage Projects
    </h2>
    <div>
        <button class="btn btn-success me-2" onclick="exportProjects()">
            <i class="fas fa-download"></i> Export
        </button>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Project
        </a>
    </div>
</div>

<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="40"><input type="checkbox" id="selectAll"></th>
                        <th width="80">Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Technologies</th>
                        <th>Featured</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td><input type="checkbox" class="project-checkbox" value="{{ $project->id }}"></td>
                        <td>
                            @if($project->image && Storage::disk('public')->exists($project->image))
                                <img src="{{ asset('storage/' . $project->image) }}" 
                                     class="img-thumbnail" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                            @else
                                <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" 
                                     style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $project->title }}</strong>
                            <br>
                            <small class="text-muted">{{ Str::limit($project->description, 60) }}</small>
                        </td>
                        <td><span class="badge bg-info">{{ $project->category }}</span></td>
                        <td>
                            <div class="tech-tags">
                                @foreach(explode(',', $project->technologies) as $tech)
                                    <span class="badge bg-secondary mb-1">{{ trim($tech) }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="text-center">
                            @if($project->is_featured)
                                <span class="badge bg-success"><i class="fas fa-star"></i> Featured</span>
                            @else
                                <span class="badge bg-secondary">Normal</span>
                            @endif
                        </td>
                        <td>{{ $project->completion_date->format('M Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" onclick="deleteProject({{ $project->id }})" class="btn btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <a href="{{ route('projects.show', $project) }}" class="btn btn-info" title="View" target="_blank">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-code fa-3x text-muted mb-3 d-block"></i>
                            <p>No projects found.</p>
                            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">Add Project</a>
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
    {{ $projects->links('pagination::bootstrap-4') }}
</div>

<style>
    .tech-tags {
        max-width: 200px;
    }
    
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Select All
    $('#selectAll').on('change', function() {
        $('.project-checkbox').prop('checked', $(this).prop('checked'));
    });
    
    function deleteProject(id) {
        Swal.fire({
            title: 'Delete Project?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = $('<form>', {
                    method: 'POST',
                    action: `/admin/projects/${id}`
                });
                form.append($('<input>', { name: '_method', value: 'DELETE', type: 'hidden' }));
                form.append($('<input>', { name: '_token', value: '{{ csrf_token() }}', type: 'hidden' }));
                $('body').append(form);
                form.submit();
            }
        });
    }
    
    function exportProjects() {
        window.location.href = '{{ route("admin.projects.export") }}';
    }
</script>
@endsection