@extends('layouts.admin')

@section('title', 'View Message')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Message from {{ $message->name }}</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Name:</strong> {{ $message->name }}</p>
                <p><strong>Email:</strong> {{ $message->email }}</p>
                <p><strong>Phone:</strong> {{ $message->phone ?: 'Not provided' }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Subject:</strong> {{ $message->subject }}</p>
                <p><strong>Received:</strong> {{ $message->created_at->format('F d, Y H:i') }}</p>
                <p><strong>Status:</strong> 
                    @if($message->is_read)
                        <span class="badge bg-success">Read</span>
                    @else
                        <span class="badge bg-warning">Unread</span>
                    @endif
                </p>
            </div>
        </div>
        <hr>
        <h5>Message:</h5>
        <p class="p-3 bg-light">{{ nl2br(e($message->message)) }}</p>
        
        <div class="mt-3">
            <a href="{{ route('admin.messages.index') }}" class="btn btn-secondary">Back to Messages</a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this message?')">Delete Message</button>
            </form>
        </div>
    </div>
</div>

<style>
    /* Small pagination */
    .pagination {
        margin: 0 !important;
        flex-wrap: wrap !important;
        gap: 4px !important;
    }
    
    .pagination .page-link {
        padding: 4px 10px !important;
        font-size: 12px !important;
        line-height: 1.4 !important;
        border-radius: 4px !important;
        color: #4e73df !important;
        background: white !important;
        border: 1px solid #e3e6f0 !important;
    }
    
    .pagination .page-link:hover {
        background: #4e73df !important;
        color: white !important;
        border-color: #4e73df !important;
    }
    
    .pagination .page-item.active .page-link {
        background: #4e73df !important;
        border-color: #4e73df !important;
        color: white !important;
    }
    
    .pagination .page-item.disabled .page-link {
        color: #adb5bd !important;
        background: #f8f9fc !important;
    }
    
    @media (max-width: 576px) {
        .pagination .page-link {
            padding: 3px 6px !important;
            font-size: 10px !important;
        }
    }
</style>
@endsection