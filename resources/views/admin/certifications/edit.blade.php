@extends('layouts.admin')

@section('title', 'Edit Certification')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Certification</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.certifications.update', $certification) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ $certification->title }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Institution</label>
                <input type="text" name="institution" class="form-control" value="{{ $certification->institution }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ $certification->description }}</textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Issue Date</label>
                    <input type="date" name="issue_date" class="form-control" value="{{ $certification->issue_date->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Expiry Date</label>
                    <input type="date" name="expiry_date" class="form-control" value="{{ $certification->expiry_date ? $certification->expiry_date->format('Y-m-d') : '' }}">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Credential ID</label>
                <input type="text" name="credential_id" class="form-control" value="{{ $certification->credential_id }}">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Verification URL</label>
                <input type="url" name="verification_url" class="form-control" value="{{ $certification->verification_url }}">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Certificate File (PDF/Image)</label>
                <input type="file" name="certificate_file" class="form-control">
                @if($certification->certificate_file)
                    <small class="text-muted">Current file: {{ basename($certification->certificate_file) }}</small>
                @endif
            </div>
            
            <button type="submit" class="btn btn-primary">Update Certification</button>
            <a href="{{ route('admin.certifications.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection