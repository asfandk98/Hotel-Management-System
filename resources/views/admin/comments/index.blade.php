@extends('admin.layouts.master')
@section('title', 'Manage Comments')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Blog Comments</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Blog</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Submitted At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($comments as $comment)
                    <tr>
                        <td>{{ $comment->id }}</td>
                        <td>
                            <a href="{{ route('blog.detail', $comment->blog->slug) }}" target="_blank">
                                {{ $comment->blog->title }}
                            </a>
                        </td>
                        <td>{{ $comment->name }}</td>
                        <td>{{ $comment->email }}</td>
                        <td>{{ $comment->message }}</td>
                        <td>
                            <span class="badge 
                                @if($comment->status == 'approved') bg-success 
                                @elseif($comment->status == 'declined') bg-danger 
                                @else bg-warning text-dark @endif">
                                {{ ucfirst($comment->status) }}
                            </span>
                        </td>
                        <td>{{ $comment->created_at->format('F d, Y h:i A') }}</td>
                        <td>
                            @if($comment->status != 'approved')
                                <a href="{{ route('admin.comments.approve', $comment->id) }}" class="btn btn-success btn-sm mb-1">Approve</a>
                            @endif
                            @if($comment->status != 'declined')
                                <a href="{{ route('admin.comments.decline', $comment->id) }}" class="btn btn-danger btn-sm mb-1">Decline</a>
                            @endif
                            <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" class="d-inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-dark btn-sm mb-1" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No comments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $comments->links() }}
    </div>
</div>
@endsection
