@extends('admin.layouts.master')

@section('title', 'Admin - Blog Listing')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Blogs</h2>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">Create New Blog</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-bordered table-responsive">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Slug</th>
                <th>Category</th>
                <th>Tags</th>
                <th>Publisher</th>
                <th>Views</th>
                <th>Status</th>
                <th>Meta Description</th>
                <th>Short Description</th>
                <th>Image</th>
                <th>Created At</th>
                <th style="width:180px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($blogs as $blog)
            <tr>
                <td>{{ $loop->iteration + ($blogs->currentPage() - 1) * $blogs->perPage() }}</td>
                <td>{{ $blog->title }}</td>
                <td>{{ $blog->slug }}</td>
                <td>{{ $blog->category ? $blog->category->name : '—' }}</td>
                <td>
                    @if($blog->tags->isNotEmpty())
                        @foreach($blog->tags as $tag)
                            <span class="badge bg-info text-dark">{{ $tag->name }}</span>
                        @endforeach
                    @else
                        —
                    @endif
                </td>
                <td>{{ $blog->publisher ?? '—' }}</td>
                <td>{{ $blog->views }}</td>
                <td>
                    @if($blog->is_live)
                        <span class="badge bg-success">Published</span>
                    @else
                        <span class="badge bg-secondary">Draft</span>
                    @endif
                </td>
                <td>{{ \Illuminate\Support\Str::limit($blog->meta_description, 50, '...') ?? '—' }}</td>
                <td>{{ \Illuminate\Support\Str::limit($blog->short_description, 50, '...') ?? '—' }}</td>
                <td>
                    @if($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" alt="Image" style="width: 80px; height: 50px; object-fit: cover;">
                    @else
                        No Image
                    @endif
                </td>
                <td>{{ $blog->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this blog?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="13" class="text-center">No blogs found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center">
        {{ $blogs->links() }}
    </div>
</div>
@endsection
