@extends('layouts.admin')

@section('title', 'Add New Service')

@section('content')
<div class="dashboard-card">
    <div class="card-header">
        <h4 class="mb-0">Add New Service</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.services.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Service Title *</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Icon Class *</label>
                    <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" 
                           placeholder="fas fa-code" required>
                    <small class="text-muted">FontAwesome icons: fas fa-code, fas fa-paint-brush, fas fa-server</small>
                    @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" required></textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Display Order</label>
                    <input type="number" name="order" class="form-control" value="0">
                    <small class="text-muted">Lower number shows first</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" checked>
                        <label class="form-check-label" for="is_active">Active (visible on website)</label>
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Save Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<div class="mt-3 dashboard-card">
    <div class="card-header">
        <h5 class="mb-0">Popular Icon Classes</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><code>fas fa-code</code> - Development</div>
            <div class="col-md-3"><code>fas fa-paint-brush</code> - Design</div>
            <div class="col-md-3"><code>fas fa-network-wired</code> - Networking</div>
            <div class="col-md-3"><code>fas fa-video</code> - CCTV</div>
            <div class="col-md-3"><code>fas fa-server</code> - System Admin</div>
            <div class="col-md-3"><code>fas fa-laptop-code</code> - IT Support</div>
            <div class="col-md-3"><code>fas fa-database</code> - Database</div>
            <div class="col-md-3"><code>fas fa-cloud</code> - Cloud</div>
        </div>
    </div>
</div>
@endsection