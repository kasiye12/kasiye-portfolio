@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
<div class="card">
    <div class="card-header"><h4>Contact Messages</h4></div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Received</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($messages as $message)
                <tr>
                    <td>{{ $message->id }}</td>
                    <td>{{ $message->name }}</td>
                    <td>{{ $message->email }}</td>
                    <td>{{ Str::limit($message->subject, 30) }}</td>
                    <td>{{ $message->is_read ? 'Read' : 'Unread' }}</td>
                    <td>{{ $message->created_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('admin.messages.show', $message) }}" class="btn btn-sm btn-info">View</a>
                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this message?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No messages found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $messages->links() }}
    </div>
</div>
@endsection