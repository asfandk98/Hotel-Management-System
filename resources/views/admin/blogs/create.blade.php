@extends('admin.layouts.master')

@section('title', 'Create New Blog')


@section('content')
<h1>Create Blog</h1>

<form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="slug" class="form-label">Slug</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug') }}" class="form-control" required>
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
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

  <div class="mb-3">
    <label for="tags" class="form-label">Tags (comma-separated)</label>
    <input type="text" name="tags" id="tags" value="{{ old('tags') }}" class="form-control">
    <small class="text-muted">Example: travel, adventure, tips</small>
</div>

    <div class="mb-3">
        <label for="image" class="form-label">Image (optional)</label>
        <input type="file" name="image" id="image" class="form-control">
    </div>

    <div class="mb-3">
        <label for="content" class="form-label">Content</label>
      <textarea name="content" id="content" class="form-control">{{ old('content') }}</textarea>

    </div>

    <button type="submit" class="btn btn-primary">Create</button>


</form>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('content');
</script>
@endpush