<div class="mb-3">
    <label for="title">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $deal->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="category">Category</label>
    <input type="text" name="category" class="form-control" value="{{ old('category', $deal->category ?? '') }}">
</div>

<div class="mb-3">
    <label for="original_price">Original Price</label>
    <input type="number" name="original_price" class="form-control" step="0.01" value="{{ old('original_price', $deal->original_price ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="discounted_price">Discounted Price</label>
    <input type="number" name="discounted_price" class="form-control" step="0.01" value="{{ old('discounted_price', $deal->discounted_price ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="features">Features (comma-separated)</label>
    <input type="text" name="features[]" class="form-control" value="{{ old('features.0', isset($deal->features) ? implode(',', $deal->features) : '') }}">
</div>

<div class="mb-3">
    <label for="description">Description</label>
    <textarea name="description" rows="4" class="form-control">{{ old('description', $deal->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="image">Image</label>
    <input type="file" name="image" class="form-control">
    @if(isset($deal) && $deal->image)
        <img src="{{ asset('storage/' . $deal->image) }}" width="100" class="mt-2">
    @endif
</div>
