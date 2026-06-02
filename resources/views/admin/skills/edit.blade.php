@extends('layouts.admin')

@section('title', 'Edit Skill')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Skill</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.skills.update', $skill) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Skill Name</label>
                <input type="text" name="skill_name" class="form-control" value="{{ $skill->skill_name }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    <option value="development" {{ $skill->category == 'development' ? 'selected' : '' }}>Software Development</option>
                    <option value="design" {{ $skill->category == 'design' ? 'selected' : '' }}>Graphics Design</option>
                    <option value="networking" {{ $skill->category == 'networking' ? 'selected' : '' }}>Networking</option>
                    <option value="sysadmin" {{ $skill->category == 'sysadmin' ? 'selected' : '' }}>System Administration</option>
                    <option value="cctv" {{ $skill->category == 'cctv' ? 'selected' : '' }}>CCTV & Security</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Percentage (0-100)</label>
                <input type="number" name="percentage" class="form-control" value="{{ $skill->percentage }}" min="0" max="100" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Icon (optional)</label>
                <input type="text" name="icon" class="form-control" value="{{ $skill->icon }}">
            </div>
            
            <button type="submit" class="btn btn-primary">Update Skill</button>
            <a href="{{ route('admin.skills.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection