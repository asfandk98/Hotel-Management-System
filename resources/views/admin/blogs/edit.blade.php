@extends('admin.layouts.master')

@section('title', 'Edit Blog')

@section('content')

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
<h1>Edit Blog</h1>

<form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title', $blog->title) }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="slug" class="form-label">Slug</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug', $blog->slug) }}" class="form-control" required>
    </div>
<div class="mb-3">
    <label>Meta Description</label>
    <textarea name="meta_description" class="form-control">{{ old('meta_description', $blog->meta_description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Short Description</label>
    <textarea name="short_description" class="form-control">{{ old('short_description', $blog->short_description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Publisher Name</label>
    <input type="text" name="publisher" class="form-control" value="{{ old('publisher', $blog->publisher ?? '') }}">
</div>

<div class="mb-3">
    <label for="is_live" class="form-label">Status</label>
    <select name="is_live" id="is_live" class="form-select" required>
        <option value="0" {{ old('is_live', $blog->is_live ?? '') == 0 ? 'selected' : '' }}>Draft</option>
        <option value="1" {{ old('is_live', $blog->is_live ?? '') == 1 ? 'selected' : '' }}>Published</option>
    </select>
</div>
    <div class="mb-3">
        <label for="category_id" class="form-label">Category</label>
        <select name="category_id" id="category_id" class="form-select" required>
            <option value="">Select Category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (old('category_id', $blog->category_id) == $category->id) ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="tags" class="form-label">Tags</label>
        <select name="tags[]" id="tags" class="form-select" multiple>
            @foreach ($tags as $tag)
                <option value="{{ $tag->id }}" {{ $blog->tags->contains($tag->id) ? 'selected' : '' }}>
                    {{ $tag->name }}
                </option>
            @endforeach
        </select>
        <small class="form-text text-muted">Hold Ctrl (Cmd) to select multiple tags.</small>
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Image (optional)</label>
        <input type="file" name="image" id="image" class="form-control">
        @if ($blog->image)
            <img src="{{ asset('storage/' . $blog->image) }}" alt="Current Image" class="mt-2" style="max-width: 200px;">
        @endif
    </div>

    <div class="mb-3">
        <label for="content" class="form-label">Content</label>
        <textarea name="content" id="content" rows="6" class="form-control" required>{{ old('content', $blog->content) }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
