@extends('layouts.admin')

@section('title', 'Manage Experience')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Work Experience</h2>
    <a href="{{ route('admin.experiences.create') }}" class="btn btn-primary">+ Add New Experience</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Company</th>
                    <th>Position</th>
                    <th>Period</th>
                    <th>Current</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($experiences as $experience)
                <tr>
                    <td>{{ $experience->id }}</td>
                    <td>{{ $experience->company_name }}</td>
                    <td>{{ $experience->position }}</td>
                    <td>{{ $experience->start_date->format('M Y') }} - {{ $experience->is_current ? 'Present' : $experience->end_date->format('M Y') }}</td>
                    <td>{{ $experience->is_current ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('admin.experiences.edit', $experience) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.experiences.destroy', $experience) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this experience?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">No experience records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $experiences->links() }}
    </div>
</div>
@endsection