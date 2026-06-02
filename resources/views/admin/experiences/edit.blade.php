@extends('layouts.admin')

@section('title', 'Edit Experience')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Work Experience</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.experiences.update', $experience) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Company Name</label>
                <input type="text" name="company_name" class="form-control" value="{{ $experience->company_name }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Position</label>
                <input type="text" name="position" class="form-control" value="{{ $experience->position }}" required>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $experience->start_date->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $experience->end_date ? $experience->end_date->format('Y-m-d') : '' }}" {{ $experience->is_current ? 'disabled' : '' }}>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-check">
                    <input type="checkbox" name="is_current" class="form-check-input" id="currentJob" {{ $experience->is_current ? 'checked' : '' }}>
                    <span class="form-check-label">Currently Working Here</span>
                </label>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required>{{ $experience->description }}</textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Experience</button>
            <a href="{{ route('admin.experiences.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script>
    document.getElementById('currentJob').addEventListener('change', function() {
        const endDateInput = document.querySelector('input[name="end_date"]');
        endDateInput.disabled = this.checked;
        if (this.checked) {
            endDateInput.value = '';
        }
    });
</script>
@endsection