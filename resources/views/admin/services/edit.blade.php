@extends('layouts.admin')

@section('title', 'Edit Service')

@section('content')
<div class="dashboard-card">
    <div class="card-header">
        <h4 class="mb-0">Edit Service</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.services.update', $service) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Service Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ $service->title }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Icon Class *</label>
                    <input type="text" name="icon" class="form-control" value="{{ $service->icon }}" required>
                    <small class="text-muted">Current: <i class="{{ $service->icon }}"></i> {{ $service->icon }}</small>
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-control" rows="4" required>{{ $service->description }}</textarea>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Display Order</label>
                    <input type="number" name="order" class="form-control" value="{{ $service->order }}">
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" {{ $service->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active (visible on website)</label>
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection