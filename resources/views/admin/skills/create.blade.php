@extends('layouts.admin')

@section('title', 'Add Skill')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Add New Skill</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.skills.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Skill Name</label>
                <input type="text" name="skill_name" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    <option value="development">Software Development</option>
                    <option value="design">Graphics Design</option>
                    <option value="networking">Networking</option>
                    <option value="sysadmin">System Administration</option>
                    <option value="cctv">CCTV & Security</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Percentage (0-100)</label>
                <input type="number" name="percentage" class="form-control" min="0" max="100" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Icon (optional)</label>
                <input type="text" name="icon" class="form-control" placeholder="fab fa-laravel">
            </div>
            
            <button type="submit" class="btn btn-primary">Save Skill</button>
            <a href="{{ route('admin.skills.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection