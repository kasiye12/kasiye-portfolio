@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<div class="dashboard-card">
    <div class="card-header">
        <h4 class="mb-0">
            <i class="fas fa-edit me-2"></i> Edit Project
        </h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Project Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                           value="{{ old('title', $project->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="category" class="form-control @error('category') is-invalid @enderror" required>
                        <option value="">Select Category</option>
                        <option value="Web Development" {{ old('category', $project->category) == 'Web Development' ? 'selected' : '' }}>Web Development</option>
                        <option value="Web Application" {{ old('category', $project->category) == 'Web Application' ? 'selected' : '' }}>Web Application</option>
                        <option value="Enterprise System" {{ old('category', $project->category) == 'Enterprise System' ? 'selected' : '' }}>Enterprise System</option>
                        <option value="Network Engineering" {{ old('category', $project->category) == 'Network Engineering' ? 'selected' : '' }}>Network Engineering</option>
                        <option value="Security Systems" {{ old('category', $project->category) == 'Security Systems' ? 'selected' : '' }}>Security Systems</option>
                        <option value="Mobile App" {{ old('category', $project->category) == 'Mobile App' ? 'selected' : '' }}>Mobile App</option>
                        <option value="CCTV Installation" {{ old('category', $project->category) == 'CCTV Installation' ? 'selected' : '' }}>CCTV Installation</option>
                        <option value="Graphics Design" {{ old('category', $project->category) == 'Graphics Design' ? 'selected' : '' }}>Graphics Design</option>
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">Description <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                              rows="4" required>{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Technologies <span class="text-danger">*</span></label>
                    <input type="text" name="technologies" class="form-control @error('technologies') is-invalid @enderror" 
                           value="{{ old('technologies', $project->technologies) }}" required>
                    <small class="text-muted">Separate technologies with commas</small>
                    @error('technologies')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Completion Date <span class="text-danger">*</span></label>
                    <input type="date" name="completion_date" class="form-control @error('completion_date') is-invalid @enderror" 
                           value="{{ old('completion_date', $project->completion_date->format('Y-m-d')) }}" required>
                    @error('completion_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Current Image</label>
                    @if($project->image && Storage::disk('public')->exists($project->image))
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $project->image) }}" 
                                 style="max-width: 150px; border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    @else
                        <p class="text-muted">No image uploaded</p>
                    @endif
                    
                    <label class="form-label mt-2">Change Image (optional)</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" 
                           accept="image/*" id="imageInput">
                    <small class="text-muted">Max 2MB. JPG, PNG, GIF, WebP</small>
                    <div id="imagePreview" class="mt-2" style="display: none;">
                        <img id="preview" style="max-width: 150px; border-radius: 8px; border: 1px solid #ddd;">
                    </div>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Live Demo URL</label>
                    <input type="url" name="project_url" class="form-control" value="{{ old('project_url', $project->project_url) }}" 
                           placeholder="https://example.com">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">GitHub Repository URL</label>
                    <input type="url" name="github_url" class="form-control" value="{{ old('github_url', $project->github_url) }}" 
                           placeholder="https://github.com/username/repo">
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" name="is_featured" class="form-check-input" id="is_featured" 
                               {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">
                            <i class="fas fa-star text-warning"></i> Feature this project
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update Project
                </button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Image preview
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection